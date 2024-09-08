<div id='sliderDashboard' class="dashboard-stat-v2 dashboard-stat carousel-slider">
<div id="myCarousel" class="carousel slide " data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#myCarousel" data-slide-to="1"></li>
<!--        <li data-target="#myCarousel" data-slide-to="2"></li>-->
    </ol>

    <!-- Wrapper for slides -->
    @php
    $height = '350px';
        if(Helper::isMobileDevice() == true){
            $height = '130px';
        }
    @endphp





    <div class="carousel-inner" style="height:{{ $height }}">
        @php
        $activeClass = '';
        @endphp
        @if(!$sliderArr->isEmpty())
        @foreach($sliderArr as $item)
        <?php
        if ($loop->first){
            $activeClass = 'active';
        }else{
            $activeClass = '';
        }
        ?>
        <div class="item {{$activeClass}}">
            <img style="width:100%;" src="{{URL::to('/public/uploads/slider',$item->banner_image)}}" alt="Los Angeles" style="width:100%;">
        </div>
        @endforeach
        @endif
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right"></span>
        <span class="sr-only">Next</span>
    </a>
</div>
</div>
