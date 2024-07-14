<ul class="list-unstyled profile-nav">
    <li>
        @if(!empty($recruitProfile->photo))
        <img src="{{URL::to('/')}}/public/uploads/recruit/{{$recruitProfile->photo}}" class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
             alt="{{ $recruitProfile->full_name.' '.$recruitProfile->nick_name }}" style="width: 250px;height: auto;" />
        @else
        <img src="{{URL::to('/')}}/public/img/unknown.png" class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
             alt="{{ $recruitProfile->full_name.' '.$recruitProfile->nick_name }}"  style="width: 250px;height: auto;" />
        @endif
    </li>
</ul>
<!-- SIDEBAR USER TITLE -->
<div class="profile-usertitle">
    <div class="text-center profile-usertitle-name">
        {{ $recruitProfile->full_name.' ('.$recruitProfile->nick_name .')'}}</div>
</div>
