@extends('admin.layouts.app')

@section('title', 'Kategori dan Stok Makanan')
@section('page_title', 'Kategori dan Stok Makanan')
@section('page_subtitle', 'Kelola kategori dan stok menu makanan')

@section('content')

<div class="container-fluid">
    <!-- Tambah Menu -->
    <div class="modal fade" id="addOrderModalside">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Menu</h5>
                    <button class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input class="form-control" type="text" placeholder="Masukkan nama menu" />
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control">
                                <option value="">Pilih Kategori</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Cemilan/Dessert">Cemilan/Dessert</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input class="form-control" type="number" placeholder="Masukkan harga menu" />
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Jumlah Stok</label>
                            <input class="form-control" type="number" placeholder="Masukkan jumlah stok" />
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="button">Simpan Menu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Menu Makanan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="example" style="min-width: 850px">
                            <thead>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kwetiau</td>
                                    <td>20</td>
                                    <td>Rp18.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Nasgor Seafood</td>
                                    <td>15</td>
                                    <td>Rp25.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Miago</td>
                                    <td>18</td>
                                    <td>Rp15.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Bakso</td>
                                    <td>12</td>
                                    <td>Rp15.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Ayam Geprek</td>
                                    <td>10</td>
                                    <td>Rp20.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Menu Minuman</h4>
                </div>
                <div class="card-body">
                    <table class="display responsive nowrap w-100" id="responsiveTable">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Es Teh</td>
                                <td>30</td>
                                <td>Rp5.000</td>
                                <td>Tersedia</td>
                                <td>Stok mencukupi</td>
                            </tr>
                            <tr>
                                <td>Kopi</td>
                                <td>20</td>
                                <td>Rp10.000</td>
                                <td>Tersedia</td>
                                <td>Stok mencukupi</td>
                            </tr>
                            <tr>
                                <td>Smoothies</td>
                                <td>12</td>
                                <td>Rp15.000</td>
                                <td>Tersedia</td>
                                <td>Stok mencukupi</td>
                            </tr>
                            <tr>
                                <td>Sop Buah</td>
                                <td>15</td>
                                <td>Rp12.000</td>
                                <td>Tersedia</td>
                                <td>Stok mencukupi</td>
                            </tr>
                            <tr>
                                <td>Es Dawet</td>
                                <td>20</td>
                                <td>Rp8.000</td>
                                <td>Tersedia</td>
                                <td>Stok mencukupi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Menu Cemilan/Dessert</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="example2" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Cookies</td>
                                    <td>15</td>
                                    <td>Rp8.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Kentang Goreng</td>
                                    <td>20</td>
                                    <td>Rp12.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Pisang Goreng</td>
                                    <td>15</td>
                                    <td>Rp10.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Croissant</td>
                                    <td>10</td>
                                    <td>Rp15.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                                <tr>
                                    <td>Donat</td>
                                    <td>18</td>
                                    <td>Rp7.000</td>
                                    <td>Tersedia</td>
                                    <td>Stok mencukupi</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Nama Menu</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{ asset('assets/admin/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/admin/vendor/datatables/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/plugins-init/datatables.init.js') }}"></script>

        @endsection
