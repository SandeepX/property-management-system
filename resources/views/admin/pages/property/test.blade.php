@extends('admin.layout.master')

@section('title','Add Property')

@section('content')
    <div class="fields">
        <div class="entry input-group col-xs-3">
            <input class="form-control" name="fields[]" type="text" placeholder="Type something" />
            <span class="input-group-btn">
                            <button class="btn btn-success btn-add" type="button">
                                <span class="glyphicon glyphicon-plus"></span>
                            </button>
                        </span>
        </div>
    </div>



@endsection

{{-- Dynamic fields are handled by Alpine in resources/js/app-ui.js. --}}