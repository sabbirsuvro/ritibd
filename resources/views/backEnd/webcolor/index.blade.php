@extends('backEnd.layouts.master')

@section('title','Website Color Settings')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-lg-12 mx-auto">

            <div class="card shadow">

                <div class="card-body">

                    <form action="{{ route('webcolors.update',$webcolor->id) }}" method="POST">
                        @csrf

                        <h5 class="mb-3 text-primary">
                            Frontend Colors
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Frontend Main Color</label>

                                <div class="input-group">

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        name="frontend_main_color"
                                        value="{{ old('frontend_main_color',$webcolor->frontend_main_color) }}">

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('frontend_main_color',$webcolor->frontend_main_color) }}"
                                        readonly>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Frontend Secondary Color</label>

                                <div class="input-group">

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        name="frontend_secondary_color"
                                        value="{{ old('frontend_secondary_color',$webcolor->frontend_secondary_color) }}">

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('frontend_secondary_color',$webcolor->frontend_secondary_color) }}"
                                        readonly>

                                </div>

                            </div>

                        </div>

                        <hr>

                        <h5 class="mb-3 text-success">
                            Backend Colors
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Backend Main Color</label>

                                <div class="input-group">

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        name="backend_main_color"
                                        value="{{ old('backend_main_color',$webcolor->backend_main_color) }}">

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('backend_main_color',$webcolor->backend_main_color) }}"
                                        readonly>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Backend Secondary Color</label>

                                <div class="input-group">

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        name="backend_secondary_color"
                                        value="{{ old('backend_secondary_color',$webcolor->backend_secondary_color) }}">

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('backend_secondary_color',$webcolor->backend_secondary_color) }}"
                                        readonly>

                                </div>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Backend Body Color</label>

                                <div class="input-group">

                                    <input
                                        type="color"
                                        class="form-control form-control-color"
                                        name="backend_body_color"
                                        value="{{ old('backend_body_color',$webcolor->backend_body_color) }}">

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('backend_body_color',$webcolor->backend_body_color) }}"
                                        readonly>

                                </div>

                            </div>

                        </div>

                        <hr>

                        <button class="btn btn-primary btn-lg">
                            <i class="fa fa-save"></i>
                            Save Changes
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection

@section('script')

<script>

$('input[type=color]').on('input',function(){

    $(this).next('input').val($(this).val());

});

</script>

@endsection
