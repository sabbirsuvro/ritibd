@extends('backEnd.layouts.master')
@section('title','Web Section Settings')
@section('content')

<div class="card">
    <div class="card-header">
        <h4>Web Section Settings</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('websection_publish.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Hero Section</label>

                <select name="hero_section" class="form-control">

                    <option value="only_banner"
                        {{ $setting->hero_section=='only_banner'?'selected':'' }}>
                        Only Banner
                    </option>

                    <option value="sidebar_with_banner"
                        {{ $setting->hero_section=='sidebar_with_banner'?'selected':'' }}>
                        Sidebar With Banner
                    </option>

                    <option value="banner_with_2_ads"
                        {{ $setting->hero_section=='banner_with_2_ads'?'selected':'' }}>
                        Banner With 2 Ads
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label>Show Category On Home</label>

                <select name="category_show_home" class="form-control">
                    <option value="1" {{ $setting->category_show_home ? 'selected':'' }}>Yes</option>
                    <option value="0" {{ !$setting->category_show_home ? 'selected':'' }}>No</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Show Hot Deal On Home</label>

                <select name="hotdeal_show_home" class="form-control">
                    <option value="1" {{ $setting->hotdeal_show_home ? 'selected':'' }}>Yes</option>
                    <option value="0" {{ !$setting->hotdeal_show_home ? 'selected':'' }}>No</option>
                </select>
            </div>

            <div class="mb-3">
    <label>Show Review On Home</label>

    <select name="review_show_home" class="form-control">
        <option value="1" {{ $setting->review_show_home ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ !$setting->review_show_home ? 'selected' : '' }}>No</option>
    </select>
</div>
            <div class="mb-3">
    <label>Mobile Nav Btn Show on Home</label>

    <select name="mobilenav_show_home" class="form-control">
        <option value="1" {{ $setting->mobilenav_show_home ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ !$setting->mobilenav_show_home ? 'selected' : '' }}>No</option>
    </select>
</div>

            <button class="btn btn-primary">
                Update Settings
            </button>

        </form>

    </div>
</div>

@endsection
