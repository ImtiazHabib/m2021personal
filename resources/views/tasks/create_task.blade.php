@extends('layouts.master')

@section('content')

  {{-- main body section start --}}
  <section class="body_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h3 class="column-title">Create Task</h3>
          <!-- contact form works with formspree.io  -->
          <!-- contact form activation doc: https://docs.themefisher.com/constra/contact-form/ -->
          <form action="{{ route('store_task') }}" method="post">
            @csrf
            <div class="error-container"></div>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Title</label>
                  <input class="form-control form-control-name" name="title" type="text">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Description</label>
                  <input class="form-control form-control-name" name="description" type="text">
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group mb-3">
                  <label class="input-group-text" for="inputGroupSelect01">Status</label>
                  <select class="form-select" id="inputGroupSelect01" name="status">


                    <option value="pending">Pending</option>
                    <option value="in progress">In Pending</option>
                    <option value="completed">Completed</option>


                  </select>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="form-group">
                  <label>Due Date</label>
                  <input class="form-control form-control-name" name="due_date" type="date">
                </div>
            </div>
            <div class="form-group">
              <div class="form-group">
                  <label>user id</label>
                  <input class="form-control form-control-name" name="user_id" type="number">
                </div>
            </div>
            <div class="text-right"><br>
              <button class="btn btn-primary solid blank" type="submit">create task</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  {{-- main body section start --}}

@endsection