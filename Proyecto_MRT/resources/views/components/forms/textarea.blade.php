@props([
    'labelText' => null,
    'id',
    'required' => false,
    'defaultValue' => null
])

    <label for="{{$id}}" class="form-label">
        <span class="text-danger">{{ $required ? '*' : '' }}</span>
        {{$labelText != null ? $labelText : ucfirst($id) }}: 
        
    </label>
    <textarea {{$required ? 'required' : '' }} 
    rows="3"
    name="{{$id}}" 
    id="{{$id}}" 
    class="form-control" 
    >{{old($id,$defaultValue)}}</textarea>
    @error($id)
    <small class="text-danger">{{'*'.$message}}</small>
    @enderror