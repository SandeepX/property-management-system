@extends('admin.layout.master')

@section('title','Add Faq')

@section('content')
    <div class="dt-content">

        <div class="row dt-masonry">

            <div class="col-md-12 dt-masonry__item">


                <ol class="mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="active breadcrumb-item"><a href="{{route('faqs.index')}}">Faqs</a> </li>
                    <li class="active breadcrumb-item"><a href="{{route('faqs.create')}}">Create</a> </li>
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
                            <h3 class="dt-card__title">Add Faq</h3>
                        </div>

                    </div>

                        <div class="dt-card__body">

                            <form id="form" method="post" action="{{route('faqs.store')}}">

                            {{ csrf_field()}}

                                <div class="form-group">
                                    <label for="question">Question</label>
                                    <input type="text" class="form-control" id="question" name="question" value="{{ old('question') }}"
                                           aria-describedby="emailHelp1"
                                           placeholder="Enter Question">
                                    <span class="text-danger">{{ $errors->first('question') }}</span>
                                </div>

                                <div class="form-group">
                                    <label for="answer">Answer</label>
                                    <textarea class="form-control" id="summernote" rows="5" name="answer" placeholder="Short Description">{{ old('answer') }}</textarea>
                                </div>


                                <div class="form-group">
                                    <label for="video_id">Youtube Video Id</label>
                                    <input type="text" class="form-control" id="video_id" name="video_id" value="{{ old('video_id') }}"
                                           placeholder="Eg: PO2UPCckeg4">
                                </div>

                                <div class="form-group">

                                    <div class="custom-control custom-checkbox mb-3">
                                        <input type="checkbox" id="customcheckboxInline5"
                                               name="status"
                                               class="custom-control-input">
                                        <label class="custom-control-label" for="customcheckboxInline5">Active</label>
                                    </div>
                                </div>

                                <button class="btn btn-primary" type="submit">Add Question</button>


                            </form>

                        </div>
                    </div>
            </div>


        </div>

    </div>
@endsection

@push('scripts')
    @include('admin.pages.faqs.faq-scripts')

@endpush