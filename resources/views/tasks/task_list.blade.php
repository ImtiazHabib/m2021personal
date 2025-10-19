@extends('layouts.master')

@section('content')

  {{-- main body section start --}}
  <section class="body_section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="ts-intro">
            <h2 class="into-title">Hello </h2>
            <h3 class="into-sub-title">All Task List of this User</h3>
            @session('success')
              <div class="alert alert-success" role="alert">
                {{ session('success') }}
              </div>
            @endsession
            {{-- table start --}}
            <table class="table ">
              <thead>
                <tr>
                  <th scope="col">#SL</th>
                  <th scope="col">Title</th>
                  <th scope="col">Description</th>
                  <th scope="col">Due Date</th>
                  <th scope="col">Status</th>
                  <th scope="col">User</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($tasks as $task)
                  <th scope="row">{{ $loop->iteration }}</th>
                  <td class="lineheight">

                    {{ $task->title }}

                  </td>
                  <td class="lineheight"> {{ $task->description }}</td>
                  <td class="lineheight"> {{ $task->due_date }}</td>
                  <td>
                    @if ($task->status == "completed")
                      <span class="badge badge-success">{{ $task->status }}</span>
                    @elseif ($task->status == "in progress")
                      <span class="badge badge-warning">{{ $task->status }}</span>
                    @elseif ($task->status == "pending")
                      <span class="badge badge-danger">{{ $task->status }}</span>

                    @endif

                  </td>
                  <td class="lineheight"> {{ $task->user_id }}</td>
                  <td class="lineheight">
                    {{-- action section --}}
                      <!-- active and delete mentor start -->
                      <ul class="edit_trash_button">

                         {{-- only login user can edit either admin or normal user condition start --}}
                         
                         <li>
                          <a href="{{ route('show_task_edit', $task->id) }}">
                            <i class="fas fa-edit"></i>
                          </a>
                        </li>
                          
                         {{-- only login user can edit either admin or normal user condition end --}}
                       

                        
                          <li>
                          <!-- Button trigger modal -->
                          <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            <i class="fas fa-trash"></i>
                          </button>
                        </li>
                        
                      {{-- only admin can delete donor end --}}
                        
                      </ul>
                      <!-- active and delete mentor end -->
                  </td>
                  </tr>

                @empty
                  <div class="alert alert-primary" role="alert">
                    No task Available
                  </div>
                @endforelse

              </tbody>
            </table>
            <!-- main body end  -->
            {{-- table start --}}
          </div>
        </div>
      </div>
    </div>
  </section>
  {{-- main body section start --}}

@endsection