@extends('backEnd.layouts.master')
@section('title','Guest Orders')
@section('content')
<div class="container-fluid">
     <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('admin.order.create')}}"  target="_blank" class="btn btn-danger rounded-pill"><i class="fe-shopping-cart"></i> Add New</a>
                </div>
                <h4 class="page-title">Incomplete Orders ({{ $orders->total() }})</h4>
            </div>
        </div>
    </div>
    {{-- <div class="row mb-3">
        <div class="col-12">
            <h4></h4>
        </div>
    </div> --}}

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>SL</th>
                <th>Session ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Products</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->session_id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->address }}</td>
                <td>
                    @if($order->products)
                        <ul class="mb-0">
                            @foreach($order->products as $product)
                                <li>{{ $product['name'] ?? 'Unknown' }} - Qty: {{ $product['qty'] ?? 0 }}</li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <!-- Single Delete Button -->
                    <form method="POST" action="{{ route('incompleteorderdestroy', $order->id) }}" class="d-inline delete-single">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $orders->links('pagination::bootstrap-4') }}
</div>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script>
$(document).ready(function(){

    // Select All
    $(".checkall").change(function(){
        $(".checkbox").prop('checked', $(this).prop("checked"));
    });

    // Bulk Delete
    $(".order_delete").click(function(e){
        e.preventDefault();

        var url = $(this).data("url");

        var order_ids = [];

        $(".checkbox:checked").each(function(){
            order_ids.push($(this).val());
        });

        if(order_ids.length === 0){
            alert("Please select at least one order.");
            return;
        }

        if(!confirm("Are you sure you want to delete selected orders?")){
            return;
        }

        $.ajax({
            url: url,
            type: "POST",
            data: {
                order_ids: order_ids,
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
                alert(response.message);
                location.reload();
            },
            error: function(){
                alert("Something went wrong!");
            }
        });

    });

});
</script>
@endsection
