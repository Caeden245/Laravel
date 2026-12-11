<x-layout title="List the bosses">
  @auth
  <h1>Here's a list of bosses</h1>
  @foreach ($bosses as $boss)
    <div>
      <a href="/bosses/{{ $boss->id }}">{{ $boss->bossname }}</a>
      <p>{{ $boss->description }}</p>
      <p>HP: {{ $boss->hp }}</p>
      <p>Location: {{ $boss->location }}</p>
      <p>Weakness: {{ $boss->weaknesses->name }}</p>
      
      
    </div>
  @endforeach
  @endauth
  @guest
  <p> Please log in to view the contents of this website
  </p>
  @endguest
</x-layout>