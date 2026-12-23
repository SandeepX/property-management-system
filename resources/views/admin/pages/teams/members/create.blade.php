@extends('admin.layout.master')

@section('title','Add Member')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('members.index')}}">Members</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('members.create')}}">Create</a> </li>
                </ol>

            </div>

        </div>

        <div class="dt-page__header">
            <h1 class="dt-page__title"></h1>
        </div>

    @include('partials.messages')

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item ">
                <div class="dt-card">

                    <div class="dt-card__header">

                        <div class="dt-card__heading">
                            <h3 class="dt-card__title">Add Member</h3>
                        </div>

                    </div>

                    <div class="dt-card__body">

                        <form id="form" method="post" action="{{route('members.store')}}" enctype="multipart/form-data">

                        {{ csrf_field()}}

                            <div class="form-group">
                                <label for="title">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                                       placeholder="Enter Full Name">
                            </div>

                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="team_category">Category</label>

                                        <select name="team_category" id="team_category" class="form-control js-example-basic-single" >

                                            <option selected disabled>Select Team Category</option>

                                            @foreach($teamCategories as $category)

                                                <option value="{{$category->id}}"  {{ old('team_category') == $category->id? 'selected' : '' }}> {{$category->name}}</option>

                                                <p class="text-center">Zero Type</p>


                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="designation">Designation</label>

                                        <select name="designation" id="designation" class="form-control js-example-basic-single" >

                                            <option selected disabled>Select Designation</option>

                                            @foreach($designations as $desig)

                                                <option value="{{$desig->id}}"  {{ old('designation') == $desig->id? 'selected' : '' }}> {{$desig->title}}</option>

                                                <p class="text-center">Zero Type</p>


                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="facebook" class="label-color">Facebook</label>

                                        <input id="facebook" type="url" value="{{old('facebook')}}" class="form-control" name="facebook"
                                               placeholder="Enter Facebook URL">

                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="form-group">
                                        <label for="linkedin">LinkedIn</label>
                                        <input type="url" class="form-control" id="linkedin" name="linkedin" value="{{old('linkedin')}}"
                                               placeholder="Enter LinkedIn URL">
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-xl-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload_img" name="image">
                                            <label class="custom-file-label" for="image">Choose Member Image</label>
                                        </div>
                                    </div>

                                    <div id="image_preview">

                                    </div>

                                </div>
                            </div>


                            <div class="form-group">

                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" id="customcheckboxInline5"
                                           name="status"
                                           class="custom-control-input" {{old('status') ==1 ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="customcheckboxInline5">Active</label>
                                </div>
                            </div>


                            <button class="btn btn-primary" type="submit">Add</button>


                        </form>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')

    @include('partials.image-preview-scripts')
    @include('admin.pages.teams.members.members-scripts')

@endpush