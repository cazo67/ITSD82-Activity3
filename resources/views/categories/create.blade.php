@extends('layouts.app')

@section('title', 'Add Category')
@section('page_title', 'Add Category')
@section('page_subtitle', 'Create a new category')

@section('content')

  {{-- LEFT (1/4): Tips / Actions --}}
  <div class="card add-task-card">
    <h2>Guide</h2>
    <p>Category name must be unique.</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Name</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Required. Max 255 characters.
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Description</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Optional. You can keep it short.
          </div>
        </div>
      </div>

      <a class="btn btn-ghost" style="text-align:center;" href="
