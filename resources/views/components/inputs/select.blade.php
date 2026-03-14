@props(['id', 'name', 'type' => 'text', 'label'=>null, 'value'=> '', 'options'=>[]])

<div class="mb-4">
    @if($label)
    <label class="block text-gray-700" for="{{$id}}">{{$label}}</label>
    @endif

    <select id="{{$id}}" name="{{$name}}" 
        class="w-full px-4 py-2 border rounded focus:outline-none @error($name) border-red-500 @enderror">
        
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{$optionValue}}" {{old($name,$value)==$optionValue ? 'selected' : ''}}>{{$optionLabel}}</option>
        @endforeach
        
        {{-- <option value="Full-Time" selected>Full-Time</option>
        <option value="Part-Time">Part-Time</option>
        <option value="Contract">Contract</option>
        <option value="Temporary">Temporary</option>
        <option value="Internship">Internship</option>
        <option value="Volunteer">Volunteer</option>
        <option value="On-Call">On-Call</option> --}}
    </select>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{$message}}</p>
    @enderror
</div>