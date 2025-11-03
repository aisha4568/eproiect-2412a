@extends('admin.layout')

@section('content')

  
<table class="table container col-md-6 bg-white text-dark p-4 mt-5 rounded shadow ">
<thead>
<tr>
<th scope="col">id</th>
<th scope="col">name</th>
<th scope="col">age</th>
<th scope="col">gender</th>
<th scope="col">image</th>
<th scope="col">vaccine type</th>
</tr>
</thead>
<tbody>
 @foreach ($records as $chil )
<tr>
<td>{{ $chil->id }}</td>
<td>{{ $chil->name }}</td>
<td>{{ $chil->age }}</td> 
<td>{{ $chil->gender }}</td> 
<td>{{ $chil->vaccinetype}}</td> 

<td>
     <img src="{{ url('uploads/'.$chil->image) }}" width="80" height="80" class="rounded"> 
</td>
<td>
    
</td> 


</tr>



 @endforeach 










</table>








@endsection