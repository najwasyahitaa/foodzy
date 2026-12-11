@extends('landing.layouts.app')

@section('title', 'Ulasan | Foodzy')

@section('content')
<section class="shop-description-section fix section-padding pt-0">
<div class="container pt-100">
<div class="shop-description_inner">
<ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4" id="myTab" role="tablist">
<li class="nav-item" role="presentation">
<button aria-controls="home" aria-selected="true" class="nav-link p-0 active" data-bs-target="#home" data-bs-toggle="tab" id="home-tab" role="tab" type="button">
                            Product Description
                        </button>
</li>
<li class="nav-item" role="presentation">
<button aria-controls="profile" aria-selected="false" class="nav-link p-0" data-bs-target="#profile" data-bs-toggle="tab" id="profile-tab" role="tab" type="button">
                            Specification
                        </button>
</li>
<li class="nav-item" role="presentation">
<button aria-controls="profile01" aria-selected="false" class="nav-link p-0" data-bs-target="#profile01" data-bs-toggle="tab" id="profile-tab01" role="tab" type="button">
                            (4) Reviews
                        </button>
</li>
</ul>
<div class="tab-content" id="myTabContent">
<div aria-labelledby="home-tab" class="tab-pane fade show active" id="home" role="tabpanel">
<p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
<h4 class="mb-1 text-black">Key Features</h4>
<ul class="d-flex flex-column before-list">
<li class="position-relative fs-16 text-black d-flex align-items-center"> Loaded with fresh,
                                sautéed mushrooms</li>
<li class="position-relative fs-16 text-black d-flex align-items-center">Infused with chili
                                flakes for a spicy kick</li>
<li class="position-relative fs-16 text-black d-flex align-items-center">Flavored with
                                garlic and aromatic herbs</li>
<li class="position-relative fs-16 text-black d-flex align-items-center">Rich and creamy
                                sauce perfectly coats the pasta</li>
<li class="position-relative fs-16 text-black d-flex align-items-center">Vegetarian-friendly
                                and full of bold taste</li>
<li class="position-relative fs-16 text-black d-flex align-items-center">Ideal for lunch or
                                dinner with a spicy twist</li>
</ul>
</div>
<div aria-labelledby="profile-tab" class="tab-pane fade" id="profile" role="tabpanel">
<p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
</div>
<div aria-labelledby="profile-tab01" class="tab-pane fade" id="profile01" role="tabpanel">
<p class="fs-16 heading-font mb-sm-3 mb-2">
                            Indulge in the bold flavors of our Spicy Mushroom Pasta — a perfect fusion of heat and
                            creaminess. Fresh mushrooms are
                            sautéed with garlic,
                            chili flakes, and herbs, then blended into a rich, spicy sauce that coats every strand of
                            pasta. Ideal for those who
                            crave a kick in every bite,
                            this dish delivers warmth, comfort, and irresistible taste in one bowl.
                        </p>
</div>
</div>
</div>
</div>
</section>
@endsection
