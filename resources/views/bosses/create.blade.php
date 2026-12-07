<x-layout title="Add new Boss">
  <h1>Add a new Boss</h1>
  

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


  <form method="POST" action="/bosses">
    @csrf
    <div>
      <label for="bossname">BossName:</label>
      <input type="text" id="bossname" name="bossname" />
    </div>
    <div>
      <label for="location">Location:</label>
      <input type="text" id="location" name="location" />
    </div>
      <div>
      <label for="hp">Hp:</label>
      <input type="text" id="hp" name="hp" />
    </div>
    <div>
      <label for="description">Description:</label>
      <input type="text" id="description" name="description" />
    </div>
    <div>
      <label for="weakness_id">Weakness:</label>
<select name="weakness_id" id="weakness_id">
    @foreach ($weaknesses as $weakness)
        <option value="{{ $weakness->id }}">{{ $weakness->name }}</option>
    @endforeach
</select>
    
    </div>
    <div>
      <button type="submit">Save the Boss Information</button>
    </div>
  </form>
</x-layout>