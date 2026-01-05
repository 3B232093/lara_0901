@extends('admin.layouts.master')

@section('page-title', 'Edit article')

@section('page-content')
<div class="container-fluid px-4">
    <h1 class="mt-4">文章管理</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">文章一覽表</a></li>
        <li class="breadcrumb-item active">編輯文章</li>
    </ol>

    {!! Form::model($post, ['route' => ['admin.posts.update', $post->id], 'method' => 'PATCH', 'role' => 'form']) !!}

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
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.posts.index') }}">返回</a>
            <button type="submit" class="btn btn-primary btn-sm">更新</button>
        </div>

    {!! Form::close() !!}
</div>
@endsection
