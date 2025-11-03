@props(['input', 'old_value'])
<option value={{$input}} {{old($old_value) == $input ? 'selected' : ''}}>{{$slot}}</option>
