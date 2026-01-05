@extends('admin.layouts.master')

@section('page-title', 'Create article')

@section('page-content')
<div class="container-fluid px-4">
    <h1 class="mt-4">文章管理</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">新增文章</li>
    </ol>
    <div class="alert alert-danger alert-dismissible" role="alert" id="liveAlert">
        <strong>錯誤！</strong> 請修正以下問題：
        <ul>
            <li>錯誤 1</li>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
   {!! Form::open(['route' => 'admin.posts.store', 'method' => 'POST', 'role' => 'form']) !!}

        <div class="mb-3">
            <label class="form-label">文章標題</label>
            {{ Form::text('title', null, ['class' => 'form-control', 'placeholder' => '請輸入文章標題']) }}
        </div>

        <div class="mb-3">
            <label class="form-label">文章內容</label>
            {{ Form::textarea('content', null, ['class' => 'form-control', 'rows' => 10, 'placeholder' => '請輸入文章內容']) }}
        </div>

        <div class="mb-3">
            <label class="form-label">精選</label>
            {{ Form::select('is_feature', [0 => '否', 1 => '是'], null, ['class' => 'form-control']) }}
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary btn-sm">儲存</button>
        </div>

    {!! Form::close() !!}

</div>
@endsection
