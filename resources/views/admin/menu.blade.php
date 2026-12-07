@extends('admin.layouts.app')

@section('title', 'Kelola Menu')
@section('page_title', 'Menu Makanan')
@section('page_subtitle', 'Kelola daftar makanan dan stok')

@section('content')

<div class="container-fluid">
<!-- Add Order -->
<div class="modal fade" id="addOrderModalside">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Add Menu</h5>
<button class="btn-close" data-bs-dismiss="modal" type="button">
</button>
</div>
<div class="modal-body">
<form>
<div class="form-group mb-3">
<label class="form-label">Food Name</label>
<input class="form-control" type="text"/>
</div>
<div class="form-group mb-3">
<label class="form-label">Order Date</label>
<input class="form-control" id="datepicker" type="text"/>
</div>
<div class="form-group mb-3">
<label class="form-label">Food Price</label>
<input class="form-control" type="text"/>
</div>
<div class="form-group">
<button class="btn btn-primary" type="button">Submit</button>
</div>
</form>
</div>
</div>
</div>
</div>
<div class="page-titles">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="javascript:void(0)">CMS</a></li>
<li class="breadcrumb-item active"><a href="javascript:void(0)">Menu</a></li>
</ol>
</div>
<!-- row -->
<div class="row">
<div class="col-xl-12">
<div class="filter cm-content-box box-primary">
<div class="content-title SlideToolHeader">
<div class="cpa">
<i class="fa fa-list-alt me-1"></i>Menu
								</div>
<div class="tools">
<a class="expand handle" href="javascript:void(0);"><i class="fa fa-angle-down"></i></a>
</div>
</div>
<div class="cm-content-body form excerpt">
<div class="card-body">
<div class="row align-items-center p-xl-3 p-0">
<div class="col-xl-3 col-xxl-3 mb-xl-0 mb-3">
<h6 class="mb-0">Select a menu to edit: <span class="text-danger">* </span></h6>
</div>
<div class="col-xl-6 col-xxl-5 mb-xl-0 mb-3">
<select class="form-control default-select dashboard-select-2 h-auto wide">
<option value="AL">Select Menu</option>
<option value="WY">India</option>
<option value="WY">Information</option>
<option value="WY">New Menu</option>
<option value="WY">Page Menu</option>
</select>
</div>
<div class="col-xl-3 col-xxl-4">
<a class="btn btn-primary" href="javascript:void(0);">Select</a>
<span class="mx-2">or</span>
<a class="text-primary" href="javascript:void(0);">create new menu</a>
</div>
</div>
</div>
</div>
</div>
<div class="row">
<div class="col-xl-4">
<div class="filter cm-content-box box-primary">
<div class="content-title SlideToolHeader">
<div class="cpa">
											Menu
										</div>
<div class="tools">
<a class="expand handle" href="javascript:void(0);"><i class="fa fa-angle-down"></i></a>
</div>
</div>
<div class="cm-content-body form excerpt">
<div class="card-body">
<div class="filter cm-content-box box-primary border">
<div class="content-title border-0 SlideToolHeader">
<div class="cpa">
														page
													</div>
<div class="tools">
<a class="expand handle" href="javascript:void(0);"><i class="fa fa-angle-down"></i></a>
</div>
</div>
<div class="cm-content-body form excerpt border-top">
<div class="card-body ItemsCheckboxSec">
<ul class="tab-my nav nav-tabs" id="myTab" role="tablist">
<li class="nav-item" role="presentation">
<button aria-controls="Viewall-tab-pane" aria-selected="true" class="nav-link active" data-bs-target="#Viewall-tab-pane" data-bs-toggle="tab" id="Viewall-tab" role="tab" type="button">View All</button>
</li>
<li class="nav-item" role="presentation">
<button aria-controls="Search-tab-pane" aria-selected="false" class="nav-link" data-bs-target="#Search-tab-pane" data-bs-toggle="tab" id="Search-tab" role="tab" type="button">Search</button>
</li>
</ul>
<div class="tab-content" id="myTabContent">
<div aria-labelledby="Viewall-tab" class="tab-pane fade show active" id="Viewall-tab-pane" role="tabpanel" tabindex="0">
<div class="menu-tabs">
<div class="form-check mb-2">
<input class="form-check-input" id="flexCheckDefault" type="checkbox" value=""/>
<label class="form-check-label" for="flexCheckDefault">
																		Privacy Policy 
																	  </label>
</div>
<div class="form-check mb-2">
<input class="form-check-input" id="flexCheckDefault-1" type="checkbox" value=""/>
<label class="form-check-label" for="flexCheckDefault-1">
																		Contact Us 
																	  </label>
</div>
<div class="form-check mb-2">
<input class="form-check-input" id="flexCheckDefault-2" type="checkbox" value=""/>
<label class="form-check-label" for="flexCheckDefault-2">
																		Important Information 
																	  </label>
</div>
<div class="form-check mb-2">
<input class="form-check-input" id="flexCheckDefault-3" type="checkbox" value=""/>
<label class="form-check-label" for="flexCheckDefault-3">
																		About Us 
																	  </label>
</div>
<div class="form-check mb-2">
<input class="form-check-input" id="flexCheckDefault-4" type="checkbox" value=""/>
<label class="form-check-label" for="flexCheckDefault-4">
																		Dummy Co 
																	  </label>
</div>
</div>
</div>
<div aria-labelledby="Search-tab" class="tab-pane fade" id="Search-tab-pane" role="tabpanel" tabindex="0">
<div class="menu-tabs">
<label class="form-label" for="exampleFormControlInput1">Search</label>
<input class="form-control" id="exampleFormControlInput1" placeholder="Enter Page Name" type="text"/>
</div>
</div>
<div class="d-flex align-items-center flex-wrap">
<a class="checkAllInput" href="javascript:void(0);">Select All</a><span class="mx-2">|</span>
<a class="unCheckAllInput" href="javascript:void(0);">Deselect All</a>
</div>
<a class="btn btn-primary btn-sm dz-menu-btn">Add to Menu</a>
</div>
</div>
</div>
</div>
<div class="filter cm-content-box box-primary border">
<div class="content-title border-0 SlideToolHeader">
<div class="cpa">
														Links 
													</div>
<div class="tools">
<a class="expand handle" href="javascript:void(0);"><i class="fa fa-angle-down"></i></a>
</div>
</div>
<div class="cm-content-body form excerpt border-top">
<div class="card-body">
<div class="row align-items-center">
<div class="col-xl-4">
<h6>URL</h6>
</div>
<div class="col-xl-8">
<input class="form-control mb-2" placeholder="" type="text"/>
</div>
<div class="col-xl-4">
<h6 class="mb-xl-0 text-nowrap">Link Text</h6>
</div>
<div class="col-xl-8">
<input class="form-control" placeholder="Menu items" type="text"/>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-8">
<div class="filter cm-content-box box-primary">
<div class="content-title flex-wrap">
<div class="cpa d-flex align-items-center flex-wrap">
											Menu Name
											<input class="form-control w-auto ms-2" placeholder="information" type="text"/>
</div>
<button class="btn btn-primary light ms-sm-auto mb-2 mb-sm-0" type="button">Save Menu</button>
</div>
<div class="cm-content-body form excerpt rounded-0">
<div class="card-body">
<h6 class="">Menu Structure</h6>
<p class="text-black fs-14">Add Menu items from the column on the left.</p>
<div class="col-xl-12">
<div class="dd" id="nestable">
<ol class="dd-list accordion" id="accordionExample">
<!-- <div class="dd-handle"></div> -->
<li class="accordion-item dd-item menu-ac-item" data-id="1">
<div class="accordion-header position-relative">
<div class="move-media dd-handle">
<i class="fa-solid fa-arrows-up-down-left-right"></i>
</div>
<button aria-controls="collapseOne" aria-expanded="true" class="accordion-button" data-bs-target="#collapseOne" data-bs-toggle="collapse" type="button">
																Contact Us
															  </button>
</div>
<div class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseOne">
<div class="accordion-body">
<div class="row">
<div class="col-xl-12">
<form>
<div class="mb-3">
<label class="form-label">URL</label>
<input class="form-control" placeholder="https://bodyclub.dexignzone.com/xhtml/about-us.html" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Navigation Label</label>
<input class="form-control" placeholder="Contact Us" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Title Attribute</label>
<input class="form-control" placeholder="Contact Us" type="text"/>
</div>
</form>
</div>
<div class="d-flex align-items-center">
<a class="btn-link fs-13" href="javascript:void(0);">Remove</a><span class="mx-2">|</span>
<a aria-controls="collapseOne" aria-expanded="false" class="btn-link fs-13" data-bs-target="#collapseOne" data-bs-toggle="collapse" href="javascript:void(0);">
																			Cancel
																		  </a>
</div>
</div>
</div>
</div>
</li>
<li class="accordion-item dd-item menu-ac-item" data-id="2">
<div class="accordion-header position-relative">
<div class="move-media dd-handle">
<i class="fa-solid fa-arrows-up-down-left-right"></i>
</div>
<button aria-controls="collapseTwo" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseTwo" data-bs-toggle="collapse" type="button">
																Privacy Policy
															  </button>
</div>
<div class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseTwo">
<div class="accordion-body">
<div class="row">
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Navigation Label</label>
<input class="form-control" placeholder="Privacy Policy" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Title Attribute</label>
<input class="form-control" placeholder="Privacy Policy" type="text"/>
</div>
</form>
</div>
<div class="col-xl-12">
<p class="dz-terms">Original: <a href="javascript:void(0);">Privacy Policy</a></p>
</div>
<div class="d-flex align-items-center">
<a class="btn-link fs-13" href="javascript:void(0);">Remove</a><span class="mx-2">|</span>
<a aria-controls="collapseTwo" aria-expanded="false" class="btn-link fs-13" data-bs-target="#collapseTwo" data-bs-toggle="collapse" href="javascript:void(0);">
																			Cancel
																		  </a>
</div>
</div>
</div>
</div>
</li>
<li class="accordion-item dd-item menu-ac-item" data-id="3">
<div class="accordion-header position-relative">
<div class="move-media dd-handle">
<i class="fa-solid fa-arrows-up-down-left-right"></i>
</div>
<button aria-controls="collapseThree" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseThree" data-bs-toggle="collapse" type="button">
																Terms and Conditions
															  </button>
</div>
<div class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseThree">
<div class="accordion-body">
<div class="row">
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Navigation Label</label>
<input class="form-control" placeholder="Terms and Conditions" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Title Attribute</label>
<input class="form-control" placeholder="Terms and Conditions" type="text"/>
</div>
</form>
</div>
<div class="col-xl-12">
<p class="dz-terms">Original: <a href="javascript:void(0);">Terms and Conditions</a></p>
</div>
<div class="d-flex align-items-center">
<a class="btn-link fs-13" href="javascript:void(0);">Remove</a><span class="mx-2">|</span>
<a aria-controls="collapseThree" aria-expanded="false" class="btn-link fs-13" data-bs-target="#collapseThree" data-bs-toggle="collapse" href="javascript:void(0);">
																			Cancel
																		  </a>
</div>
</div>
</div>
</div>
</li>
<li class="accordion-item dd-item menu-ac-item" data-id="4">
<div class="accordion-header position-relative">
<div class="move-media dd-handle">
<i class="fa-solid fa-arrows-up-down-left-right"></i>
</div>
<button aria-controls="collapseFour" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseFour" data-bs-toggle="collapse" type="button">
																About Us
															  </button>
</div>
<div class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseFour">
<div class="accordion-body">
<div class="row">
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Navigation Label</label>
<input class="form-control" placeholder="About Us" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Title Attribute</label>
<input class="form-control" placeholder="About Us" type="text"/>
</div>
</form>
</div>
<div class="col-xl-12">
<p class="dz-terms">Original: <a href="javascript:void(0);">About Us</a></p>
</div>
<div class="d-flex align-items-center">
<a class="btn-link fs-13" href="javascript:void(0);">Remove</a><span class="mx-2">|</span>
<a aria-controls="collapseFour" aria-expanded="false" class="btn-link fs-13" data-bs-target="#collapseFour" data-bs-toggle="collapse" href="javascript:void(0);">
																			Cancel
																		  </a>
</div>
</div>
</div>
</div>
</li>
<li class="accordion-item dd-item menu-ac-item" data-id="5">
<div class="accordion-header position-relative">
<div class="move-media dd-handle">
<i class="fa-solid fa-arrows-up-down-left-right"></i>
</div>
<button aria-controls="collapseFive" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#collapseFive" data-bs-toggle="collapse" type="button">
																Important Information
															  </button>
</div>
<div class="accordion-collapse collapse" data-bs-parent="#accordionExample" id="collapseFive">
<div class="accordion-body">
<div class="row">
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Navigation Label</label>
<input class="form-control" placeholder="Important Information" type="text"/>
</div>
</form>
</div>
<div class="col-xl-6">
<form>
<div class="mb-3">
<label class="form-label">Title Attribute</label>
<input class="form-control" placeholder="" type="text"/>
</div>
</form>
</div>
<div class="col-xl-12">
<p class="dz-terms">Original: <a href="javascript:void(0);">Terms and Conditions</a></p>
</div>
<div class="d-flex align-items-center">
<a class="btn-link fs-13" href="javascript:void(0);">Remove</a><span class="mx-2">|</span>
<a aria-controls="collapseFive" aria-expanded="false" class="btn-link fs-13" data-bs-target="#collapseFive" data-bs-toggle="collapse" href="javascript:void(0);">
																			Cancel
																		  </a>
</div>
</li>
</ol>
</div>
<div class="filter cm-content-box box-primary style-1 mb-0 border-0">
<div class="content-title">
<div class="cpa">
												Delete Menu									</div>
<button class="btn btn-secondary light my-2" type="button">Save Menu</button>
</div>

<script src="{{ asset('assets/admin/vendor/nestable2/js/jquery.nestable.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/plugins-init/nestable-init.js') }}"></script>
<script src="{{ asset('assets/admin/js/dashboard/cms.js') }}"></script>
@endsection
