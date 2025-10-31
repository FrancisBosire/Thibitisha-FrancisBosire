@extends('layouts.admin')

@section('title','Add Role')

@section('content')
   
   <form id="addRole" method="POST" action="{{ route('roles.store') }}">
     @csrf
    <label for="name"> Name</label>
    <input name="name"  required class="form-control">

    <label for="description"> Description</label>
    <textarea name="description"   class="form-control"></textarea>

    <input type="submit" class="btn btn-success" value="Add Role">
   <a href="{{  URL ::to('/') }}"> Back</a>
   </form>