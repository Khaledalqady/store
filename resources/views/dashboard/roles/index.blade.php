@extends('layouts.dashboard')

@section('title', 'Roles')

@section('breabcrumb')
  <li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')

<div class="mb-5">
    @can('create',App\Models\Role::class)
    {{-- @if(Auth::user()->can('roles.create')) --}}
    <a href="{{ route('dashboard.roles.create') }}" class="btn btn-sm btn-outline-primary mr-2">Create</a>
        @endcan
    {{-- @endif --}}
   
        {{-- <a href="{{ route('dashboard.roles.trash') }}" class="btn btn-sm btn-outline-dark">Trash</a> --}}

</div>

<x-alert type=""success/>
<x-alert type="info"/>

{{-- <form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-4">
    <x-form.input name="name" placeholder="Name" class="mx-2" :value="request('name')" />
    <select name="status" class="form-control mx-2">
        <option value="">ALL</option>
        <option value="active" @selected(request('status')== 'active')>Active</option>
        <option value="archived" @selected(request('status')== 'archived')>Archived</option>
    </select>
    <button class="btn btn-dark mx-2">Filter</button>
</form> --}}
<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th>Created At</th>
            <th colspan="2"></th>
        </tr>
    </thead>
    <tbody>
       
             @forelse ( $roles as $role )
            
        <tr>
            <td>{{ $role->id }}</td>
            <td><a href="{{ route('dashboard.categories.show',$role->id) }}">{{ $role->name }}</a></td>
            <td>{{ $role->created_at }}</td>
            <td>
                @can('update',$role)
                <a href="{{ route('dashboard.roles.edit',$role->id) }}" class="btn btn-sm btn-outline-success">edit</a>
                @endcan
                
            </td>
            <td>
                @can('delete',$role)
                <form action="{{ route('dashboard.roles.destroy',$role->id) }}" method="post">
                    @csrf
                    <input type="hidden" name="_method" value="delete">
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
                @endcan
            </td>
        </tr>
         @empty
         <tr>
            <td colspan="4">No roles defined..</td>
         </tr>
             @endforelse
       
    </tbody>
</table>
{{ $roles->withQueryString()->links() }}
@endsection