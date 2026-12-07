@extends('admin.layouts.app')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Informasi pelanggan Foodzy')

@section('content')

<div class="container-fluid">
<!-- Add Order -->
<div class="modal fade" id="addOrderModalside">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Add Menus</h5>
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
<li class="breadcrumb-item"><a href="javascript:void(0)">Shop</a></li>
<li class="breadcrumb-item active"><a href="javascript:void(0)">Customers</a></li>
</ol>
</div>
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table class="table table-responsive-lg mb-0 table-striped">
<thead>
<tr>
<th class="pe-3">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkAll" type="checkbox"/>
<label class="form-check-label" for="checkAll"></label>
</div>
</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th class="ps-5 width200">Billing Address
                                                </th>
<th>Joined</th>
<th></th>
</tr>
</thead>
<tbody id="customers">
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox1" type="checkbox"/>
<label class="form-check-label" for="checkbox1"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Ricky Antony</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:ricky@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:2012001851">(201) 200-1851</a></td>
<td class="py-2 ps-5 wspace-no">2392 Main Avenue, Penasauka</td>
<td class="py-2">30/03/2018</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox2" type="checkbox"/>
<label class="form-check-label" for="checkbox2"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Emma Watson</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:emma@example.com">info@example.com</a>
</td>
<td class="py-2"> <a href="tel:2122288403">(212) 228-8403</a></td>
<td class="py-2 ps-5 wspace-no">2289 5th Avenue, New York
                                                </td>
<td class="py-2">11/07/2017</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox3" type="checkbox"/>
<label class="form-check-label" for="checkbox3"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Rowen Atkinson</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:rown@example.com">info@example.com</a>
</td>
<td class="py-2"> <a href="tel:2012001851">(201) 200-1851</a></td>
<td class="py-2 ps-5 wspace-no">112 Bostwick Avenue, Jersey City
                                                </td>
<td class="py-2">05/04/2016</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox4" type="checkbox"/>
<label class="form-check-label" for="checkbox4"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Antony Hopkins</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:antony@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:9013243127">(901) 324-3127</a></td>
<td class="py-2 ps-5 wspace-no">3448 Ile De France St #242, </td>
<td class="py-2">05/04/2018</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox5" type="checkbox"/>
<label class="form-check-label" for="checkbox5"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Jennifer Schramm</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:jennifer@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:8283829631">(828) 382-9631</a></td>
<td class="py-2 ps-5 wspace-no">659 Hannah Street, Charlotte
                                                </td>
<td class="py-2">17/03/2016</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox6" type="checkbox"/>
<label class="form-check-label" for="checkbox6"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Raymond Mims</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:raymond@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:5624685646">(562) 468-5646</a></td>
<td class="py-2 ps-5 wspace-no">2298 Locust Court, Artesia
                                                </td>
<td class="py-2">12/07/2014</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox7" type="checkbox"/>
<label class="form-check-label" for="checkbox7"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Michael Jenkins</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:jenkins@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:3026138829">(302) 613-8829</a></td>
<td class="py-2 ps-5 wspace-no">4678 Maud Street, Philadelphia
                                                </td>
<td class="py-2">15/06/2014</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox8" type="checkbox"/>
<label class="form-check-label" for="checkbox8"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Kristine Cadena</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:cadena@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:3172737814">(317) 273-7814</a></td>
<td class="py-2 ps-5 wspace-no">3412 Crestview Manor, Indianapolis</td>
<td class="py-2">15/04/2015</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox9" type="checkbox"/>
<label class="form-check-label" for="checkbox9"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Ricky Antony</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:ricky@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:2012001851">(201) 200-1851</a></td>
<td class="py-2 ps-5 wspace-no">2392 Main Avenue, Penasauka</td>
<td class="py-2">30/03/2018</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox10" type="checkbox"/>
<label class="form-check-label" for="checkbox10"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Emma Watson</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:emma@example.com">info@example.com</a>
</td>
<td class="py-2"> <a href="tel:2122288403">(212) 228-8403</a></td>
<td class="py-2 ps-5 wspace-no">2289 5th Avenue, New York
                                                </td>
<td class="py-2">11/07/2017</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox11" type="checkbox"/>
<label class="form-check-label" for="checkbox11"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Rowen Atkinson</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:rown@example.com">info@example.com</a>
</td>
<td class="py-2"> <a href="tel:2012001851">(201) 200-1851</a></td>
<td class="py-2 ps-5 wspace-no">112 Bostwick Avenue, Jersey City
                                                </td>
<td class="py-2">05/04/2016</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox12" type="checkbox"/>
<label class="form-check-label" for="checkbox12"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Antony Hopkins</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:antony@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:9013243127">(901) 324-3127</a></td>
<td class="py-2 ps-5 wspace-no">3448 Ile De France St #242</td>
<td class="py-2">05/04/2018</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox13" type="checkbox"/>
<label class="form-check-label" for="checkbox13"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Jennifer Schramm</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:jennifer@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:8283829631">(828) 382-9631</a></td>
<td class="py-2 ps-5 wspace-no">659 Hannah Street, Charlotte
                                                </td>
<td class="py-2">17/03/2016</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox14" type="checkbox"/>
<label class="form-check-label" for="checkbox14"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<div class=""><img alt="/" class="rounded-circle img-fluid" src="./images/avatar/5.png" width="30"/>
</div>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Raymond Mims</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:raymond@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:5624685646">(562) 468-5646</a></td>
<td class="py-2 ps-5 wspace-no">2298 Locust Court, Artesia
                                                </td>
<td class="py-2">12/07/2014</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox15" type="checkbox"/>
<label class="form-check-label" for="checkbox15"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Michael Jenkins</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:jenkins@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:3026138829">(302) 613-8829</a></td>
<td class="py-2 ps-5 wspace-no">4678 Maud Street, Philadelphia
                                                </td>
<td class="py-2">15/06/2014</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
<tr class="btn-reveal-trigger">
<td class="py-2">
<div class="form-check custom-checkbox mx-2">
<input class="form-check-input" id="checkbox16" type="checkbox"/>
<label class="form-check-label" for="checkbox16"></label>
</div>
</td>
<td class="py-3">
<a href="javascript:void(0);">
<div class="media d-flex align-items-center">
<div class="avatar avatar-xl me-2">
<img alt="/" class="rounded-circle img-fluid" src="./images/avatar/1.png" width="30"/>
</div>
<div class="media-body">
<h5 class="mb-0 fs--1">Kristine Cadena</h5>
</div>
</div>
</a>
</td>
<td class="py-2"><a href="mailto:cadena@example.com">info@example.com</a></td>
<td class="py-2"> <a href="tel:3172737814">(317) 273-7814</a></td>
<td class="py-2 ps-5 wspace-no">3412 Crestview Manor, Indianapolis</td>
<td class="py-2">15/04/2015</td>
<td class="py-2 text-end">
<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" data-bs-toggle="dropdown" type="button"><span class="fs--1"><svg height="18px" version="1.1" viewbox="0 0 24 24" width="18px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg></span></button>
<div class="dropdown-menu dropdown-menu-end border py-0">
<div class="py-2"><a class="dropdown-item" href="#!">Edit</a><a class="dropdown-item text-danger" href="#!">Delete</a></div>
</div>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>


<script src="{{ asset('assets/admin/vendor/highlightjs/highlight.pack.min.js') }}"></script>
@endsection
