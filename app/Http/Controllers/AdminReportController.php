<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminReportController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $now = Carbon::now();

        // ------------------------------------------------------------
        // 1. Deteksi otomatis nama tabel & kolom
        // ------------------------------------------------------------
        $orders = $this->table(['orders', 'pesanan', 'pesanans']);
        $items  = $this->table([
            'order_items',
            'order_details',
            'detail_pesanan',
            'detail_pesanans',
            'pesanan_items',
            'pesanan_detail'
        ]);
        $menus  = $this->table(['menus', 'foods', 'menu', 'makanan', 'products']);
        $cats   = $this->table(['categories', 'kategori', 'kategoris', 'category'], false);

        $iOrder = $this->column($items, ['order_id', 'pesanan_id']);
        $iMenu  = $this->column($items, ['menu_id', 'food_id', 'product_id', 'makanan_id']);
        $iQty   = $this->column($items, ['quantity', 'qty', 'jumlah']);

        $oStatus = $this->column($orders, ['status', 'order_status', 'status_pesanan'], false);

        $mName  = $this->column($menus, ['name', 'nama', 'nama_menu', 'title']);
        $mPrice = $this->column($menus, ['price', 'harga'], false);
        $mImage = $this->column($menus, ['image', 'gambar', 'foto', 'photo', 'img'], false);
        $mCatFk = $this->column($menus, ['category_id', 'kategori_id'], false);
        $mCatTx = $this->column($menus, ['category', 'kategori'], false);

        $cName = $cats
            ? $this->column($cats, ['name', 'nama', 'nama_kategori', 'title'], false)
            : null;

        // ------------------------------------------------------------
        // 2. Data menu dan kategori
        // ------------------------------------------------------------
        $menuQuery = DB::table($menus . ' as m');

        if ($cats && $mCatFk && $cName) {
            $menuQuery->leftJoin($cats . ' as c', 'c.id', '=', 'm.' . $mCatFk)
                ->select('m.*', DB::raw('c.' . $cName . ' as cat_name'));
        } else {
            $menuQuery->select('m.*');
        }

        $info = [];

        foreach ($menuQuery->get() as $m) {
            $cat = $m->cat_name ?? ($mCatTx ? ($m->{$mCatTx} ?? '') : '');

            $info[$m->id] = [
                'id'       => $m->id,
                'name'     => $m->{$mName},
                'price'    => $mPrice ? (float) $m->{$mPrice} : 0,
                'img'      => $this->img($mImage ? ($m->{$mImage} ?? null) : null),
                'category' => Str::upper($cat ?: '-'),
                'group'    => $this->group($cat),
            ];
        }

        // ------------------------------------------------------------
        // 3. Semua baris penjualan
        // ------------------------------------------------------------
        $q = DB::table($items . ' as oi')
            ->join($orders . ' as o', 'o.id', '=', 'oi.' . $iOrder)
            ->whereNotNull('o.created_at');

        if ($oStatus) {
            $q->whereNotIn('o.' . $oStatus, [
                'cancelled',
                'canceled',
                'dibatalkan',
                'batal',
                'failed',
                'expired',
                'gagal'
            ]);
        }

        $rows = $q->select(
            'oi.' . $iMenu . ' as menu_id',
            DB::raw('oi.' . $iQty . ' as qty'),
            'o.created_at'
        )
            ->get()
            ->map(fn($r) => (object) [
                'menu_id' => $r->menu_id,
                'qty'     => (int) $r->qty,
                'at'      => Carbon::parse($r->created_at),
            ])
            ->filter(fn($r) => isset($info[$r->menu_id]))
            ->values();

        $sum = fn($c) => $c->groupBy('menu_id')
            ->map(fn($g) => $g->sum('qty'))
            ->sortDesc();

        // ------------------------------------------------------------
        // 4. Menu Paling Favorit
        // ------------------------------------------------------------
        $grand = $rows->sum('qty');

        $fav = [
            'all'      => [],
            'makanan'  => [],
            'minuman'  => [],
            'dessert'  => []
        ];

        foreach ($sum($rows) as $id => $qty) {
            $row = $info[$id] + [
                'total'   => $qty,
                'percent' => $grand ? round($qty / $grand * 100, 1) : 0,
            ];

            $fav['all'][] = $row;
            $fav[$info[$id]['group']][] = $row;
        }

        // ------------------------------------------------------------
        // 5. Menu Terlaris berdasarkan periode
        // ------------------------------------------------------------
        $windows = [
            'bulanan'  => $now->copy()->subDays(29)->startOfDay(),
            'mingguan' => $now->copy()->subDays(6)->startOfDay(),
            'harian'   => $now->copy()->startOfDay(),
        ];

        $terlaris = [];

        foreach ($windows as $key => $start) {
            $terlaris[$key] = $sum(
                $rows->filter(fn($r) => $r->at->gte($start))
            )
                ->map(fn($qty, $id) => $info[$id] + ['total' => $qty])
                ->values();
        }

        $harian = $terlaris['harian']->take(5);

        // ------------------------------------------------------------
        // 6. Menu Trending
        // ------------------------------------------------------------
        $trending = [];

        foreach ($windows as $key => $start) {
            $len = max(1, $now->timestamp - $start->timestamp);
            $prevStart = $start->copy()->subSeconds($len);

            $cur = $rows->filter(fn($r) => $r->at->gte($start));

            $prev = $rows->filter(
                fn($r) => $r->at->gte($prevStart) && $r->at->lt($start)
            );

            $curSum = $sum($cur);
            $prevSum = $sum($prev);
            $total = $cur->sum('qty');

            $trending[$key] = $curSum->take(5)->map(
                function ($qty, $id) use ($info, $cur, $prevSum, $start, $len, $total) {
                    $buckets = [0, 0, 0, 0];

                    foreach ($cur->where('menu_id', $id) as $r) {
                        $i = min(
                            3,
                            (int) floor(
                                ($r->at->timestamp - $start->timestamp) / $len * 4
                            )
                        );

                        $buckets[max(0, $i)] += $r->qty;
                    }

                    $mx = max($buckets);
                    $pts = [];

                    foreach ($buckets as $i => $v) {
                        $pts[] = round($i * 47 / 3, 2) . ' ' .
                            ($mx > 0 ? round(28.5 - $v / $mx * 27, 2) : 28.5);
                    }

                    return $info[$id] + [
                        'total'      => $qty,
                        'percent'    => $total ? round($qty / $total * 100, 1) : 0,
                        'up'         => $qty >= ($prevSum[$id] ?? 0),
                        'spark'      => implode(',', $buckets),
                        'spark_line' => implode(' ', $pts),
                    ];
                }
            )->values();
        }

        // ------------------------------------------------------------
        // 7. Grafik Pesanan
        // ------------------------------------------------------------
        $chart = [];

        $labels = $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $d = $now->copy()->subDays($i);

            $labels[] = $d->translatedFormat('d M');

            $data[] = $rows->filter(
                fn($r) => $r->at->isSameDay($d)
            )->sum('qty');
        }

        $chart['harian'] = $this->pack(
            $labels,
            $data,
            $now->copy()->subDays(6)->startOfDay(),
            $rows,
            $now
        );

        $labels = $data = [];

        $firstWeek = $now->copy()->startOfWeek()->subWeeks(7);

        for ($i = 7; $i >= 0; $i--) {
            $s = $now->copy()->startOfWeek()->subWeeks($i);
            $e = $s->copy()->endOfWeek();

            $labels[] = $s->translatedFormat('d M');

            $data[] = $rows->filter(
                fn($r) => $r->at->between($s, $e)
            )->sum('qty');
        }

        $chart['mingguan'] = $this->pack(
            $labels,
            $data,
            $firstWeek,
            $rows,
            $now
        );

        $labels = $data = [];

        $firstMonth = $now->copy()->startOfMonth()->subMonths(11);

        for ($i = 11; $i >= 0; $i--) {
            $s = $now->copy()->startOfMonth()->subMonths($i);
            $e = $s->copy()->endOfMonth();

            $labels[] = $s->year === $now->year
                ? $s->translatedFormat('M')
                : $s->translatedFormat("M 'y");

            $data[] = $rows->filter(
                fn($r) => $r->at->between($s, $e)
            )->sum('qty');
        }

        $chart['bulanan'] = $this->pack(
            $labels,
            $data,
            $firstMonth,
            $rows,
            $now
        );

        return view('admin.laporan', compact(
            'fav',
            'terlaris',
            'harian',
            'trending',
            'chart'
        ));
    }

    // ------------------------------------------------------------
    // Helper
    // ------------------------------------------------------------

    private function pack(array $labels, array $data, $rangeStart, $rows, $now): array
    {
        $total = array_sum($data);

        $first = $rows->filter(
            fn($r) => $r->at->gte($rangeStart)
        )
            ->sortBy(fn($r) => $r->at->timestamp)
            ->first();

        $days = 1;

        if ($first) {
            $days = max(
                1,
                intdiv(
                    $now->copy()->startOfDay()->timestamp -
                        $first->at->copy()->startOfDay()->timestamp,
                    86400
                ) + 1
            );
        }

        return [
            'labels' => $labels,
            'data'   => $data,
            'total'  => $total,
            'avg'    => round($total / $days, 1),
        ];
    }

    private function table(array $candidates, bool $required = true): ?string
    {
        foreach ($candidates as $t) {
            if (Schema::hasTable($t)) {
                return $t;
            }
        }

        if ($required) {
            abort(500, 'Tabel tidak ditemukan. Dicari: ' . implode(', ', $candidates));
        }

        return null;
    }

    private function column(string $table, array $candidates, bool $required = true): ?string
    {
        foreach ($candidates as $c) {
            if (Schema::hasColumn($table, $c)) {
                return $c;
            }
        }

        if ($required) {
            abort(
                500,
                "Kolom tidak ditemukan di tabel {$table}. Dicari: " . implode(', ', $candidates)
            );
        }

        return null;
    }

    private function group($name): string
    {
        $n = Str::lower((string) $name);

        if (Str::contains($n, ['minum', 'drink', 'beverage'])) {
            return 'minuman';
        }

        if (Str::contains($n, ['camil', 'cemil', 'dessert', 'snack'])) {
            return 'dessert';
        }

        return 'makanan';
    }

    private function img($path): string
    {
        if ($path) {
            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }

            $path = ltrim($path, '/');

            foreach (['storage/', '', 'images/', 'uploads/', 'img/'] as $prefix) {
                if (file_exists(public_path($prefix . $path))) {
                    return asset($prefix . $path);
                }
            }
        }

        return asset('assets/admin/images/card/pic4.jpg');
    }
}
