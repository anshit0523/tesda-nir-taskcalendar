@extends('layouts.main')

@section('title', $title)
@section('breadcrumb', $title)
@section('page_title', $title)

@section('content')
    <div class="bg-white border border-slate-200 rounded-lg p-8 text-center">
        <div class="w-14 h-14 mx-auto rounded-full bg-blue-50 flex items-center justify-center mb-4">
            <i data-lucide="construction" class="w-7 h-7 text-[#0041A5]"></i>
        </div>

        <h2 class="text-lg font-bold text-[#0B2A5B]">
            {{ $title }}
        </h2>

        <p class="text-sm text-slate-500 mt-2">
            {{ $description }}
        </p>

        <span class="inline-flex mt-5 px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
            Module Under Development
        </span>
    </div>
@endsection