@extends('admin.layouts.app')

@section('title', 'Data Pesanan')
@section('page_title', 'Data Pesanan')
@section('page_subtitle', 'Kelola pesanan pelanggan')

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
							Semua Status
							<i class="las la-angle-down ms-3"></i>
</a>
<div class="dropdown-menu dropdown-menu-center">
<a class="dropdown-item" href="javascript:void(0);"><span class="text-primary">Dalam Pengiriman</span></a>
<a class="dropdown-item" href="javascript:void(0);"><span class="text-primary">Pesanan Baru</span></a>
<a class="dropdown-item" href="javascript:void(0);"><span class="text-success">Pesanan Sampai di Tujuan</span></a>
</div>
</div>
<input class="d-inline-block form-control date-button btn btn-primary light btn-rounded" id="timepicker" placeholder="Hari Ini"/>
</div>
<div class="row">
<div class="col-lg-12">
<div class="table-responsive rounded card-table">
<table class="table border-no order-table mb-4 table-responsive-lg dataTablesCard" id="example5">
<thead class="thead-white">
<tr>
<th>Nomor Pesanan</th>
<th>Tanggal</th>
<th>Nama Pembeli</th>
<th>Nama Menu</th>
<th>Harga</th>
<th>Status Pesanan</th>
<th></th>
</tr>
</thead>
<tbody>
<tr class="alert alert-dismissible border-0">
<td>#5552375</td>
<td>26 Maret 2020, 02:12 AM</td>
<td>Emilia Johanson</td>
<td>Nasi Goreng</td>
<td>Rp18.000</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>Dalam Pengiriman</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>Rendy Greenlee</td>
<td>Nasi Ayam Cabe Garam</td>
<td>Rp16.000</td>
<td>
<span class="text-primary">Pesanan Baru</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>Jessica Wong</td>
<td>Nasi Ayam Katsu</td>
<td>Rp15.000</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>Dalam Pengiriman</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>Veronica</td>
<td>Mie Bangladesh</td>
<td>Rp12.000</td>
<td>
<span class="text-primary">Pesanan Baru</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>Samantha Bake</td>
<td>Nasi Goreng Spesial</td>
<td>Rp25.000</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>Dalam Pengiriman</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>David Horison</td>
<td>Salt Bread</td>
<td>Rp30.000</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>Dalam Pengiriman</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>Olivia Shine</td>
<td>Es Krim Vanilla Toping Strawberry</td>
<td>Rp22.000</td>
<td>
<span class="text-primary">
<svg class="me-2" fill="none" height="12" viewbox="0 0 12 12" width="12" xmlns="http://www.w3.org/2000/svg">
<circle cx="6" cy="6" fill="#EA7A9A" r="6"></circle>
</svg>Dalam Pengiriman</span>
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
<td>26 Maret 2020, 12:42 AM</td>
<td>James WItcwicky</td>
<td>Kentang Goreng</td>
<td>Rp18.000</td>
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


<script src="{{ asset('assets/admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
<script src="{{ asset('assets/admin/js/plugins-init/material-date-picker-init.js') }}"></script>
<script src="{{ asset('assets/admin/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script>
(function($) {
		 
			var table = $('#example5').DataTable({
				searching: false,
				paging:true,
				select: false,
				//info: false,         
				lengthChange:false,
				responsive: true
				
			});
			$('#example tbody').on('click', 'tr', function () {
				var data = table.row( this ).data();
				
			});
		   
		})(jQuery);
</script>
@endsection
