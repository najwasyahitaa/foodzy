@extends('admin.layouts.app')

@section('title', 'Data Pembayaran')
@section('page_title', 'Pembayaran')
@section('page_subtitle', 'Kelola pembayaran pesanan')

@section('content')

<!-- row -->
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
<div class="form-group">
<label class="text-black font-w500">Food Name</label>
<input class="form-control" type="text"/>
</div>
<div class="form-group">
<label class="text-black font-w500">Order Date</label>
<input class="form-control" id="datepicker" type="text"/>
</div>
<div class="form-group">
<label class="text-black font-w500">Food Price</label>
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
<div class="d-sm-flex mb-lg-4 mb-2">
<div class="dropdown mb-2 ms-auto me-3">
<a aria-expanded="false" class="btn btn-primary btn-rounded light" data-bs-toggle="dropdown" href="javascript:void(0)">
<i class="las la-bolt scale5 me-1"></i>
							All Status
							<i class="las la-angle-down ms-3"></i>
</a>
<div class="dropdown-menu dropdown-menu-center">
<a class="dropdown-item" href="javascript:void(0);"><span class="text-primary">On Delivery</span></a>
<a class="dropdown-item" href="javascript:void(0);"><span class="text-primary">New Order</span></a>
<a class="dropdown-item" href="javascript:void(0);"><span class="text-success">Delivery</span></a>
</div>
</div>
<input class="d-inline-block form-control date-button btn btn-primary light btn-rounded" id="timepicker" placeholder="Today"/>
</div>
<div class="row">
<div class="col-lg-12">
<div class="table-responsive rounded card-table">
<table class="table border-no order-table mb-4 table-responsive-lg dataTablesCard" id="example5">
<thead class="thead-white">
<tr>
<th>Kode Pesanan</th>
<th>Date</th>
<th>Customer Name</th>
<th>Location</th>
<th>Amount</th>
<th>Status Order</th>
<th></th>
</tr>
</thead>
<tbody>
<tr class="alert alert-dismissible border-0">
<td>#5552375</td>
<td>26 March 2020, 02:12 AM</td>
<td>Emilia Johanson</td>
<td>67 St. John’s Road London</td>
<td>$251.16</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>On Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552356</td>
<td>26 March 2020, 12:42 AM</td>
<td>Rendy Greenlee</td>
<td>32 The Green London</td>
<td>$44.99</td>
<td>
<span class="text-primary">New Order</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552388</td>
<td>26 March 2020, 12:42 AM</td>
<td>Jessica Wong</td>
<td>11 Church Road London</td>
<td>$24.17</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>On Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552323</td>
<td>26 March 2020, 12:42 AM</td>
<td>Veronica</td>
<td>21 King Street London</td>
<td>$74.92</td>
<td>
<span class="text-primary">New Order</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552322</td>
<td>26 March 2020, 12:42 AM</td>
<td>Samantha Bake</td>
<td>79 The Drive London</td>
<td>$22.18</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>On Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552358</td>
<td>26 March 2020, 12:42 AM</td>
<td>David Horison</td>
<td>981 St. John’s Road London</td>
<td>$24.17</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>On Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552311</td>
<td>26 March 2020, 12:42 AM</td>
<td>Olivia Shine</td>
<td>35 Station Road London</td>
<td>$82.46</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>On Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552351</td>
<td>26 March 2020, 12:42 AM</td>
<td>James WItcwicky</td>
<td>Corner Street 5th London</td>
<td>$164.52</td>
<td>
<span class="text-success">Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552349</td>
<td>26 March 2020, 12:42 AM</td>
<td>Roberto Carlo</td>
<td>544 Manor Road London</td>
<td>$34.41</td>
<td>
<span class="text-success">Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552397</td>
<td>26 March 2020, 12:42 AM</td>
<td>Franky Sihotang</td>
<td>6 The Avenue London</td>
<td>$45.86</td>
<td>
<span class="text-success">Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
</div>
</div>
</td>
</tr>
<tr class="alert alert-dismissible border-0">
<td>#5552397</td>
<td>26 March 2020, 12:42 AM</td>
<td>Franky Sihotang</td>
<td>6 The Avenue London</td>
<td>$45.86</td>
<td>
<span class="text-success">Delivery</span>
</td>
<td>
<div class="dropdown">
<a aria-expanded="false" data-bs-toggle="dropdown" href="javascript:void(0)">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</a>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);"><i class="las la-check-circle text-success me-3 scale5"></i>Accept Order</a>
<a aria-label="Close" class="dropdown-item" data-bs-dismiss="alert" href="javascript:void(0);"><i class="las la-times-circle text-danger me-3 scale5"></i>Reject Order</a>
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
<div class="col-12">
<div class="card">
<div class="card-header">
<h4 class="card-title">Fees Collection</h4>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="display" id="example4" style="min-width: 850px">
<thead>
<tr>
<th>Roll No</th>
<th>Student Name</th>
<th>Invoice number</th>
<th>Fees Type </th>
<th>Payment Type </th>
<th>Status </th>
<th>Date</th>
<th>Amount</th>
</tr>
</thead>
<tbody>
<tr>
<td>01</td>
<td>Tiger Nixon</td>
<td>#54605</td>
<td>Library</td>
<td>Cash</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2011/04/25</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>02</td>
<td>Garrett Winters</td>
<td>#54687</td>
<td>Library</td>
<td>Credit Card</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2011/07/25</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>03</td>
<td>Ashton Cox</td>
<td>#35672</td>
<td>Tuition</td>
<td>Cash</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2009/01/12</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>04</td>
<td>Cedric Kelly</td>
<td>#57984</td>
<td>Annual</td>
<td>Credit Card</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2012/03/29</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>05</td>
<td>Airi Satou</td>
<td>#12453</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2008/11/28</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>06</td>
<td>Brielle Williamson</td>
<td>#59723</td>
<td>Tuition</td>
<td>Cash</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2012/12/02</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>07</td>
<td>Herrod Chandler</td>
<td>#98726</td>
<td>Tuition</td>
<td>Credit Card</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2012/08/06</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>08</td>
<td>Rhona Davidson</td>
<td>#98721</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2010/10/14</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>09</td>
<td>Colleen Hurst</td>
<td>#54605</td>
<td>Annual</td>
<td>Cheque</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2009/09/15</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>10</td>
<td>Sonya Frost</td>
<td>#98734</td>
<td>Tuition</td>
<td>Credit Card</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2008/12/13</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>11</td>
<td>Jena Gaines</td>
<td>#12457</td>
<td>Tuition</td>
<td>Cash</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2008/12/19</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>12</td>
<td>Quinn Flynn</td>
<td>#36987</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2013/03/03</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>13</td>
<td>Charde Marshall</td>
<td>#98756</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2008/10/16</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>14</td>
<td>Haley Kennedy</td>
<td>#98754</td>
<td>Library</td>
<td>Cash</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2012/12/18</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>15</td>
<td>Tatyana Fitzpatrick</td>
<td>#65248</td>
<td>Annual</td>
<td>Cheque</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2010/03/17</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>16</td>
<td>Michael Silva</td>
<td>#75943</td>
<td>Tuition</td>
<td>Credit Card</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2012/11/27</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>17</td>
<td>Paul Byrd</td>
<td>#87954</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2010/06/09</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>18</td>
<td>Gloria Little</td>
<td>#98746</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2009/04/10</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>19</td>
<td>Bradley Greer</td>
<td>#98674</td>
<td>Annual</td>
<td>Cash</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2012/10/13</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>20</td>
<td>Dai Rios</td>
<td>#69875</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2012/09/26</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>21</td>
<td>Jenette Caldwell</td>
<td>#54678</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2011/09/03</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>22</td>
<td>Yuri Berry</td>
<td>#98756</td>
<td>Tuition</td>
<td>Credit Card</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2009/06/25</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>23</td>
<td>Caesar Vance</td>
<td>#86754</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2011/12/12</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>24</td>
<td>Doris Wilder</td>
<td>#34251</td>
<td>Annual</td>
<td>Cash</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2010/09/20</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>25</td>
<td>Angelica Ramos</td>
<td>#65874</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2009/10/09</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>26</td>
<td>Gavin Joyce</td>
<td>#54605</td>
<td>Female</td>
<td>Credit Card</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2010/12/22</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>27</td>
<td>Jennifer Chang</td>
<td>#54605</td>
<td>Tuition</td>
<td>Cheque</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2010/11/14</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>28</td>
<td>Brenden Wagner</td>
<td>#45687</td>
<td>Library</td>
<td>Cheque</td>
<td><span class="badge light badge-danger">Udpaid</span></td>
<td>2011/06/07</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>29</td>
<td>Fiona Green</td>
<td>#23456</td>
<td>Tuition</td>
<td>Cash</td>
<td><span class="badge light badge-success">Paid</span></td>
<td>2010/03/11</td>
<td><strong class="text-black">120$</strong></td>
</tr>
<tr>
<td>30</td>
<td>Shou Itou</td>
<td>#54605</td>
<td>Annual</td>
<td>Credit Card</td>
<td><span class="badge light badge-warning">Panding</span></td>
<td>2011/08/14</td>
<td><strong class="text-black">120$</strong></td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</div>
<div class="col-12">
<div class="card">
<div class="card-header">
<h4 class="card-title">Patient</h4>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="display" id="example5" style="min-width: 850px">
<thead>
<tr>
<th>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="checkAll" required="" type="checkbox"/>
<label class="form-check-label" for="checkAll"></label>
</div>
</th>
<th>Patient ID</th>
<th>Date Check in</th>
<th>Patient Name</th>
<th>Doctor Assgined</th>
<th>Disease</th>
<th>Status</th>
<th>Room no</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox2" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox2"></label>
</div>
</td>
<td>#P-00001</td>
<td>26/02/2020, 12:42 AM</td>
<td>Tiger Nixon</td>
<td>Dr. Cedric</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-001</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox3" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox3"></label>
</div>
</td>
<td>#P-00002</td>
<td>28/02/2020, 12:42 AM</td>
<td>Garrett Winters</td>
<td>Dr. Cedric</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-002</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox4" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox4"></label>
</div>
</td>
<td>#P-00003</td>
<td>26/02/2020, 12:42 AM</td>
<td>Ashton Cox</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-success">
<i class="fa fa-circle text-success me-1"></i>
														Recovered
													</span>
</td>
<td>AB-003</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox5" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox5"></label>
</div>
</td>
<td>#P-00004</td>
<td>29/02/2020, 12:42 AM</td>
<td>Ashton Cox</td>
<td>Dr. Cedric</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-004</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox6" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox6"></label>
</div>
</td>
<td>#P-00005</td>
<td>28/02/2020, 12:42 AM</td>
<td>Ashton Cox</td>
<td>Dr. Cedric</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-005</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox7" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox7"></label>
</div>
</td>
<td>#P-00006</td>
<td>28/02/2020, 12:42 AM</td>
<td>Ashton Cox</td>
<td>Dr. Rhona</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-006</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox8" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox8"></label>
</div>
</td>
<td>#P-00007</td>
<td>26/02/2020, 12:42 AM</td>
<td>Airi Satou</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-007</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox9" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox9"></label>
</div>
</td>
<td>#P-00008</td>
<td>29/02/2020, 12:42 AM</td>
<td>Airi Satou</td>
<td>Dr. Garrett </td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-008</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox10" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox10"></label>
</div>
</td>
<td>#P-00009</td>
<td>25/02/2020, 12:42 AM</td>
<td>Airi Satou</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-009</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox11" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox11"></label>
</div>
</td>
<td>#P-00010</td>
<td>26/02/2020, 12:42 AM</td>
<td>Airi Satou</td>
<td>Dr. Rhona</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-010</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox12" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox12"></label>
</div>
</td>
<td>#P-00011</td>
<td>28/02/2020, 12:42 AM</td>
<td>Airi Satou</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-011</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox13" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox13"></label>
</div>
</td>
<td>#P-00012</td>
<td>29/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Garrett</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-012</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox14" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox14"></label>
</div>
</td>
<td>#P-00013</td>
<td>25/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-013</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox15" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox15"></label>
</div>
</td>
<td>#P-00014</td>
<td>26/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Garrett</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-014</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox16" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox16"></label>
</div>
</td>
<td>#P-00015</td>
<td>28/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-015</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox17" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox17"></label>
</div>
</td>
<td>#P-00016</td>
<td>29/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Garrett</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-016</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox18" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox18"></label>
</div>
</td>
<td>#P-00017</td>
<td>25/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-017</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox19" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox19"></label>
</div>
</td>
<td>#P-00018</td>
<td>26/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Rhona</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-018</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox20" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox20"></label>
</div>
</td>
<td>#P-00019</td>
<td>28/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Rhona</td>
<td>Cold &amp; Flu</td>
<td>
<span class="badge light badge-danger">
<i class="fa fa-circle text-danger me-1"></i>
														New Patient
													</span>
</td>
<td>AB-019</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
</div>
</div>
</td>
</tr>
<tr>
<td>
<div class="form-check custom-checkbox ms-2">
<input class="form-check-input" id="customCheckBox21" required="" type="checkbox"/>
<label class="form-check-label" for="customCheckBox21"></label>
</div>
</td>
<td>#P-00020</td>
<td>25/02/2020, 12:42 AM</td>
<td>Sonya Frost</td>
<td>Dr. Garrett</td>
<td>Sleep Problem</td>
<td>
<span class="badge light badge-warning">
<i class="fa fa-circle text-warning me-1"></i>
														In Treatment
													</span>
</td>
<td>AB-020</td>
<td>
<div class="dropdown ms-auto text-end">
<div class="btn-link" data-bs-toggle="dropdown">
<svg height="24px" version="1.1" viewbox="0 0 24 24" width="24px"><g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1"><rect height="24" width="24" x="0" y="0"></rect><circle cx="5" cy="12" fill="#000000" r="2"></circle><circle cx="12" cy="12" fill="#000000" r="2"></circle><circle cx="19" cy="12" fill="#000000" r="2"></circle></g></svg>
</div>
<div class="dropdown-menu dropdown-menu-end">
<a class="dropdown-item" href="javascript:void(0);">Accept Patient</a>
<a class="dropdown-item" href="javascript:void(0);">Reject Order</a>
<a class="dropdown-item" href="javascript:void(0);">View Details</a>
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


<script src="{{ asset('assets/admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
<script src="{{ asset('assets/admin/js/plugins-init/material-date-picker-init.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script>
(function($) {

    $('#example4, #example5, #example6').DataTable({
        searching: false,
        paging: true,
        select: false,
        lengthChange: false,
        responsive: true
    });

})(jQuery);
</script>
@endsection
