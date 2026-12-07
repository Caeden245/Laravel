<x-layout title="Edit a boss">
    <h1>Edit the details for {{$boss->bossname}}</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="/bosses/{{$boss->id}}" method="POST">
    @csrf
    @method('PATCH')
    <div>
        <label for="bossname">Boss Name:</label>
        <!-- The text boxes are populated with values from the database ready for the user to edit -->
        <input type="text" id="bossname" name="bossname" value="{{$boss->bossname}}">
    </div>
    <div>
        <label for="hp">HP:</label>
        <input type="text" id="hp" name="hp" value="{{$boss->hp}}">
    </div>
    <div>
        <label for="location">Location:</label>
        <input type="text" id="location" name="location" value="{{$boss->location}}">
    </div>
    <div>
        <label for="description">Description:</label>
        <input type="text" id="description" name="description" value="{{$boss->description}}">
    </div>
    <label for="weakness_id">Weakness:</label>
<select name="weakness_id" id="weakness_id" required>
    @foreach ($weaknesses as $weakness)
        <option value="{{ $weakness->id }}" @selected($boss->weakness_id == $weakness->id)>
            {{ $weakness->name }}
        </option>
    @endforeach
</select>
    <div>
        <button type="submit">Save Changes</button>
    </div>
    </form>
</x-layout>