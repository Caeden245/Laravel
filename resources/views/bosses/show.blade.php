<x-layout title="Show the details for a boss">
    <h1>{{$boss->bossname}}</h1>
    <p>Description:{{$boss->description}}</p>
    <p>HP:{{$boss->hp}}</p>
    <p>Location:{{$boss->location}}</p>
    <p>Weakness:{{$boss->weaknesses->name}}</p>

    @can('edit')
    <a href='/bosses/{{$boss->id}}/edit'>
        <button>Edit</button>
    </a>

    <form method='POST' action='/bosses/{{$boss->id}}'>
        @csrf
        @method('DELETE')
        <button type='submit'>Delete</button>
    </form>
    @endcan
</x-layout>