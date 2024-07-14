<!-- Custom STYLES -->			
<link href="{{asset('public/assets/layouts/layout/css/custom.css')}}" rel="stylesheet" type="text/css" />		
<ul id="searchResult">
    @if(!$nameArr->isEmpty())
    @foreach($nameArr as $name)
    <li value="{!! $name->id !!}"><span>{{$name->full_name}}</span></li>
    @endforeach
    @else
    <li  class="no-data" value="">No results Found</li>
    @endif
</ul>