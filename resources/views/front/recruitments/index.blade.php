@extends('front.layout.app')
@section('content')
@include('front.layout.page-header',['title'=>__('Recruitment')])

<section class="service-details">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="faq-page__single faq-page__single-last">
                    <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion1">
                       @if (count($data))
                           @foreach ($data as $item )
                           <div class="accrodion {{$loop->first?'active':''}}">
                               <div class="accrodion-title">
                                   <h4 class="main-darken">{{$item->title}}</h4>
                               </div>
                               <div class="accrodion-content">
                                   <div class="inner">
                                       <div class="recruitment-custom">
                                           <span class="pe-3">
                                               <i class="fal fa-map-marker-alt icon"></i>
                                               {{$item->city}}
                                           </span>
                                           <span class="text-capitalize">
                                               <i class="fal fa-clock icon "></i>
                                                {{__($item->time_type)}}
                                           </span>
                                           <span>
                                               <i class="icon fal fa-building"></i>
                                                 {{$item->career_field}}
                                           </span>
{{--                                           <span> --}}
{{--                                               <i class="icon fal fa-calendar-alt"></i>--}}
{{--                                               {{date("d/m/Y", strtotime($item->created_at) );}}--}}
{{--                                           </span>--}}
                                           <a href="{{route('recruitments.application.create',$item->id)}}" class="thm-btn" data-vavilon="Propose to the job">{{__('Propose to the job')}}</a>
                                       </div>
                                       <h4 data-vavilon="aboutJob" class="mt-4 mb-3"></h4>
                                       <p> {{$item->description}} </p>

                                       <h4 data-vavilon="jobRequirement" class="mt-4 mb-3"></h4>
                                       <p> {!!$item->details->body!!}</p>
                                   </div>
                               </div>
                           </div>
                           @endforeach
                       @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
