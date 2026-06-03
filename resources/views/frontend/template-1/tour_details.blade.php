@extends('frontend.template-' . $templateId . '.partials.master')
@section('content')
    @php
        $product_id = $tour->id;
        $product_type = 'tour';
        $author_id = $tour->author_id;
    @endphp
    @include('frontend.template-' . $templateId . '.breadcrumb.breadcrumb')

    <!-- Start Activitis section -->
    <div class="package-details-area pt-120 mb-120">
        <div class="container">
            <div class="row">
                <div class="co-lg-12">
                    <div class="package-img-group mb-50">
                        <div class="row align-items-center g-3">
                            <div class="col-lg-6">
                                 <div class="gallery-img-wrap">
                                    <img src="{{ asset('uploads/tour/features/' . $tour->features_image) }}" alt="{{$tour->title}}">
                                    <a data-fancybox="gallery-01" href="{{ asset('uploads/tour/features/' . $tour->features_image) }}"><i
                                            class="bi bi-eye"></i></a>
                                </div>
                            </div>
                            
                            <div class="col-lg-6 h-100">
                                <div class="row g-3 h-100">
                                    @php
                                        if($tour->youtube_image && $tour->youtube_video){
                                            $gallery = $galleries->slice(0, 3);
                                        }else{
                                            $gallery = $galleries->slice(0, 4);
                                        }
                                    @endphp
                                    @foreach ($gallery as $key=>$image)
                                    @if($tour->youtube_video && $tour->youtube_image == '')
                                    @if($loop->remaining == 1 && $galleries->count() > $gallery->count())
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/tour/gallery/' . $image->image) }}" alt="gallery">
                                            <button class="StartSlideShowFirstImage"><i class="bi bi-plus-lg"></i> {{translate('View More Images')}}</button>   
                                        </div>
                                    </div>
                                    @elseif($loop->last)
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/tour/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01"
                                                href="{{$tour->youtube_video}}"><i
                                                    class="bi bi-play-circle"></i> {{translate('Watch Video')}}</a>   
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-6">
                                        <div class="gallery-img-wrap">
                                            <img src="{{ asset('uploads/tour/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01" href="{{ asset('uploads/tour/gallery/' . $image->image) }}"><i
                                                    class="bi bi-eye"></i></a>
                                        </div>
                                    </div>
                                    @endif
                                    @else
                                    @if($loop->last && $galleries->count() > $gallery->count())
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/tour/gallery/' . $image->image) }}" alt="gallery">
                                            <button class="StartSlideShowFirstImage"><i class="bi bi-plus-lg"></i> {{translate('View More Images')}}</button>   
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-6">
                                        <div class="gallery-img-wrap">
                                            <img src="{{ asset('uploads/tour/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01" href="{{ asset('uploads/tour/gallery/' . $image->image) }}"><i
                                                    class="bi bi-eye"></i></a>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    @endforeach
                                    @if($tour->youtube_image && $tour->youtube_video)
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{asset('uploads/tour/youtube/'.$tour->youtube_image)}}" alt="{{$tour->youtube_image}}">
                                            <a data-fancybox="gallery-01"
                                                href="{{$tour->youtube_video}}"><i
                                                    class="bi bi-play-circle"></i> {{translate('Watch Video')}}</a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if($galleries)
            <div class="others-image-wrap d-none"> 
                @foreach($galleries as $img)
                <a href="{{ asset('uploads/tour/gallery/' . $img->image) }}" data-fancybox="images"><img src="{{ asset('uploads/tour/gallery/' . $img->image) }}" alt="image"></a>   
                @endforeach
            </div> 
            @endif 

            <div class="row g-xl-4 gy-5">
                <div class="col-xl-8">
                    @if (!empty($tour->shoulder))
                        <div class="eg-tag2">
                            <span>{{ $tour->getTranslation('shoulder') }}</span>
                        </div>
                    @endif
                    <h2>{{ $tour->getTranslation('title') }}</h2>
                    <div class="tour-price">
                        <h3 class="">
                            @if ($tour->sale_price)
                                <span>{{ currency_symbol() . $tour->sale_price }}
                                <del>{{ currency_symbol() . $tour->price }}</del></span>@else<span>{{ currency_symbol() . $tour->price }}</span>
                            @endif
                        </h3><span>/{{ translate('per person') }}</span>
                    </div>
                    <ul class="tour-info-metalist">
                        @php
                            if($tour->enable_fixed_dates == 1 && $tour->fixed_dates){
                                    $dates = json_decode($tour->fixed_dates);
                          
                                    foreach ($dates as $key=>$date){
                                        if ($key == 1){
                                            $start_date =  new DateTime($date->start_date);
                                            $end_date =  new DateTime($date->end_date);
                                        }
                                    }

                                    $interval = $start_date->diff($end_date);
                                    $f_days = $interval->days;
                                    $f_nights = $f_days - 1;
                                }else{
                                    $start_date = null;
                                    $end_date = null;
                                    $interval = null;
                                }
                                
                        @endphp
                        @if(!empty($tour->duration))
                            @php
                                $days = (int) $tour->duration;
                                $nights = max($days - 1, 0);
                            @endphp

                            <li>
                                <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14 7C14 8.85652 13.2625 10.637 11.9497 11.9497C10.637 13.2625 8.85652 14 7 14C5.14348 14 3.36301 13.2625 2.05025 11.9497C0.737498 10.637 0 8.85652 0 7C0 5.14348 0.737498 3.36301 2.05025 2.05025C3.36301 0.737498 5.14348 0 7 0C8.85652 0 10.637 0.737498 11.9497 2.05025C13.2625 3.36301 14 5.14348 14 7ZM7 3.0625C7 2.94647 6.95391 2.83519 6.87186 2.75314C6.78981 2.67109 6.67853 2.625 6.5625 2.625C6.44647 2.625 6.33519 2.67109 6.25314 2.75314C6.17109 2.83519 6.125 2.94647 6.125 3.0625V7.875C6.12502 7.95212 6.14543 8.02785 6.18415 8.09454C6.22288 8.16123 6.27854 8.2165 6.3455 8.25475L9.408 10.0048C9.5085 10.0591 9.62626 10.0719 9.73611 10.0406C9.84596 10.0092 9.93919 9.93611 9.99587 9.83692C10.0525 9.73774 10.0682 9.62031 10.0394 9.50975C10.0107 9.39919 9.93982 9.30426 9.842 9.24525L7 7.62125V3.0625Z">
                                    </path>
                                </svg>
                                {{ translate('Duration :') }}
                                {{ $days }} {{ translate('Days') }}
                                /
                                {{ $nights }} {{ translate('Nights') }}
                            </li>
                        @elseif($start_date && $end_date)
                            <li>
                                <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14 7C14 8.85652 13.2625 10.637 11.9497 11.9497C10.637 13.2625 8.85652 14 7 14C5.14348 14 3.36301 13.2625 2.05025 11.9497C0.737498 10.637 0 8.85652 0 7C0 5.14348 0.737498 3.36301 2.05025 2.05025C3.36301 0.737498 5.14348 0 7 0C8.85652 0 10.637 0.737498 11.9497 2.05025C13.2625 3.36301 14 5.14348 14 7ZM7 3.0625C7 2.94647 6.95391 2.83519 6.87186 2.75314C6.78981 2.67109 6.67853 2.625 6.5625 2.625C6.44647 2.625 6.33519 2.67109 6.25314 2.75314C6.17109 2.83519 6.125 2.94647 6.125 3.0625V7.875C6.12502 7.95212 6.14543 8.02785 6.18415 8.09454C6.22288 8.16123 6.27854 8.2165 6.3455 8.25475L9.408 10.0048C9.5085 10.0591 9.62626 10.0719 9.73611 10.0406C9.84596 10.0092 9.93919 9.93611 9.99587 9.83692C10.0525 9.73774 10.0682 9.62031 10.0394 9.50975C10.0107 9.39919 9.93982 9.30426 9.842 9.24525L7 7.62125V3.0625Z">
                                    </path>
                                </svg>
                                {{ $f_days }} {{ translate('Days') }} / {{ $f_nights }} {{ translate('Nights') }}
                            </li>
                        @endif
                        <li>
                            <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7 7C7.92826 7 8.8185 6.63125 9.47487 5.97487C10.1313 5.3185 10.5 4.42826 10.5 3.5C10.5 2.57174 10.1313 1.6815 9.47487 1.02513C8.8185 0.368749 7.92826 0 7 0C6.07174 0 5.1815 0.368749 4.52513 1.02513C3.86875 1.6815 3.5 2.57174 3.5 3.5C3.5 4.42826 3.86875 5.3185 4.52513 5.97487C5.1815 6.63125 6.07174 7 7 7ZM14 12.8333C14 14 12.8333 14 12.8333 14H1.16667C1.16667 14 0 14 0 12.8333C0 11.6667 1.16667 8.16667 7 8.16667C12.8333 8.16667 14 11.6667 14 12.8333Z">
                                </path>
                            </svg>
                            {{ translate('Max People') }} : {{ $tour->max_people }}
                        </li>
                        <!-- <li>
                            <svg width="14" height="14" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M14 0.43748C14 0.372778 13.9856 0.308889 13.9579 0.250418C13.9302 0.191947 13.8898 0.140348 13.8398 0.0993396C13.7897 0.0583312 13.7312 0.0289339 13.6684 0.0132656C13.6057 -0.00240264 13.5402 -0.00395173 13.4768 0.00872996L9.1875 0.86623L4.89825 0.00872996C4.84164 -0.00258444 4.78336 -0.00258444 4.72675 0.00872996L0.35175 0.88373C0.252608 0.903546 0.163389 0.957088 0.099263 1.03525C0.0351366 1.11342 6.10593e-05 1.21138 0 1.31248L0 13.5625C3.90711e-05 13.6272 0.0144289 13.6911 0.0421328 13.7495C0.0698367 13.808 0.110165 13.8596 0.160212 13.9006C0.210259 13.9416 0.268779 13.971 0.331556 13.9867C0.394332 14.0024 0.459803 14.0039 0.52325 13.9912L4.8125 13.1337L9.10175 13.9912C9.15836 14.0025 9.21664 14.0025 9.27325 13.9912L13.6482 13.1162C13.7474 13.0964 13.8366 13.0429 13.9007 12.9647C13.9649 12.8865 13.9999 12.7886 14 12.6875V0.43748ZM4.375 12.3287V0.97123L4.8125 0.88373L5.25 0.97123V12.3287L4.89825 12.2587C4.84165 12.2474 4.78335 12.2474 4.72675 12.2587L4.375 12.3287ZM8.75 13.0287V1.67123L9.10175 1.74123C9.15836 1.75254 9.21664 1.75254 9.27325 1.74123L9.625 1.67123V13.0287L9.1875 13.1162L8.75 13.0287Z">
                                </path>
                            </svg>
                           {{ $tour->destinations?->destination }}
                            
                        </li> -->

                           <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 64 64" fill="none">
                            <path d="M12 8L24 12L40 8L52 12V48L40 44L24 48L12 44V8Z" stroke="#63AB45" stroke-width="4" stroke-linejoin="round"/>
                            <path d="M24 12V48" stroke="#63AB45" stroke-width="4"/>
                            <path d="M40 8V44" stroke="#63AB45" stroke-width="4"/>
                            <path d="M20 24C20 24 22 26 24 28C26 30 28 32 28 32" stroke="#63AB45" stroke-width="4" stroke-linecap="round" stroke-dasharray="4 4"/>
                            <circle cx="44" cy="44" r="16" stroke="#63AB45" stroke-width="4"/>
                            <path d="M44 36L48 44L36 48L44 36Z" fill="#63AB45"/>
                            </svg>

                            {{ $tour->tour_categories?->getTranslation('name') ?? $tour->destinations?->destination }}
                            
                        </li>
                    </ul>

                    @if($tour->starts_from || $tour->destinations || $tour->destinations_array || $tour->sub_destination)
                    <!-- Tour Planning Section -->
                    <div class="tour-planning-section mb-4">
                        <h4 class="mb-3">{{ translate('Tour Planning') }}</h4>
                        <div class="planning-route">
                            @php
                                $allDestinations = [];
                                $allSubDestinations = [];
                                
                                // Add primary destination first
                                if($tour->destinations) {
                                    $allDestinations[] = $tour->destinations->destination;
                                }
                                
                                // Add additional destinations from array
                                if($tour->destinations_array && is_array($tour->destinations_array)) {
                                    foreach($tour->destinations_array as $dest_id) {
                                        $destination = \App\Models\Destination::find($dest_id);
                                        if($destination) {
                                            $allDestinations[] = $destination->destination;
                                        }
                                    }
                                }
                                
                                // Get sub destinations
                                if($tour->sub_destination && is_array($tour->sub_destination)) {
                                    $allSubDestinations = $tour->sub_destination;
                                }
                            @endphp

                            @if($tour->starts_from)
                                <div class="route-point start-point">
                                    <div class="route-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" stroke="#63AB45" stroke-width="2" fill="#63AB45"/>
                                            <circle cx="12" cy="9" r="2.5" fill="white"/>
                                        </svg>
                                    </div>
                                    <div class="route-info">
                                        <span class="route-label">{{ translate('Starts From') }}</span>
                                        <span class="route-value">{{ $tour->starts_from }}</span>
                                    </div>
                                </div>

                                @if(count($allDestinations) > 0)
                                    <div class="route-arrow">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5 12h14m-7-7l7 7-7 7" stroke="#63AB45" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                @endif
                            @endif

                            @foreach($allDestinations as $index => $destinationName)
                                <div class="route-point destination-point">
                                    <div class="route-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke="#ff6b35" stroke-width="2" fill="#ff6b35"/>
                                            <circle cx="12" cy="10" r="3" fill="white"/>
                                        </svg>
                                    </div>
                                    <div class="route-info">
                                        <span class="route-label">{{ translate('Destination') }} {{ $index + 1 }}</span>
                                        <span class="route-value">{{ $destinationName }}</span>
                                    </div>
                                </div>

                                @if($index < count($allDestinations) - 1)
                                    <div class="route-arrow">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5 12h14m-7-7l7 7-7 7" stroke="#63AB45" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                @endif
                            @endforeach

                            @if(count($allSubDestinations) > 0)
                                <div class="sub-destinations-section">
                                    <div class="sub-destinations-label">
                                        <span class="route-label">{{ translate('Sub Destinations') }}:</span>
                                    </div>
                                    <div class="sub-destinations-flow">
                                        @foreach($allSubDestinations as $index => $subDestination)
                                            <span class="sub-destination-text">{{ $subDestination }}</span>
                                            @if($index < count($allSubDestinations) - 1)
                                                <div class="sub-arrow">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5 12h14m-7-7l7 7-7 7" stroke="#6f42c1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <style>
                    .tour-planning-section {
                        background: #f8f9fa;
                        padding: 20px;
                        border-radius: 8px;
                        border-left: 4px solid #63AB45;
                    }

                    .tour-planning-section h4 {
                        color: #2c3e50;
                        font-weight: 600;
                        margin-bottom: 15px;
                    }

                    .planning-route {
                        display: flex;
                        align-items: center;
                        gap: 15px;
                        flex-wrap: wrap;
                    }

                    .route-point {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        background: white;
                        padding: 12px 16px;
                        border-radius: 6px;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        min-width: 160px;
                        flex-shrink: 0;
                    }

                    .sub-destinations-section {
                        background: white;
                        padding: 12px 16px;
                        border-radius: 6px;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        border-left: 3px solid #6f42c1;
                        flex-shrink: 0;
                        margin-top: 10px;
                        width: 100%;
                    }

                    .sub-destinations-label {
                        margin-bottom: 5px;
                    }

                    .sub-destinations-list {
                        display: flex;
                        flex-wrap: wrap;
                        gap: 8px;
                    }

                    .sub-destination-text {
                        font-size: 14px;
                        color: #6f42c1;
                        font-weight: 600;
                        background: #f8f9fa;
                        padding: 4px 8px;
                        border-radius: 4px;
                        border: 1px solid #e9ecef;
                    }

                    .route-icon {
                        flex-shrink: 0;
                    }

                    .route-info {
                        display: flex;
                        flex-direction: column;
                    }

                    .route-label {
                        font-size: 11px;
                        color: #6c757d;
                        font-weight: 500;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }

                    .sub-destinations-section .route-label {
                        color: #6f42c1;
                        font-weight: 600;
                        font-size: 12px;
                    }

                    .route-value {
                        font-size: 14px;
                        color: #2c3e50;
                        font-weight: 600;
                        margin-top: 2px;
                        line-height: 1.3;
                    }

                    .route-arrow {
                        flex-shrink: 0;
                        opacity: 0.7;
                    }

                    .sub-destinations-flow {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 8px;
                        margin-top: 8px;
                    }

                    .sub-destination-text {
                        font-size: 14px;
                        color: #2c3e50;
                        font-weight: 500;
                    }

                    .sub-arrow {
                        flex-shrink: 0;
                        opacity: 0.7;
                    }

                    @media (max-width: 768px) {
                        .planning-route {
                            flex-direction: column;
                            align-items: stretch;
                        }
                        
                        .route-arrow {
                            align-self: center;
                            transform: rotate(90deg);
                        }
                        
                        .route-point {
                            min-width: auto;
                        }
                        
                        .sub-destinations-section {
                            margin-top: 15px;
                        }
                    }

                    @media (max-width: 576px) {
                        .tour-planning-section {
                            padding: 15px;
                        }
                        
                        .route-point {
                            padding: 10px 12px;
                            min-width: auto;
                        }
                        
                        .route-value {
                            font-size: 13px;
                        }
                        
                        .sub-destination-text {
                            font-size: 13px;
                        }
                        
                        .sub-destinations-flow {
                            display: flex;
                            align-items: center;
                            flex-wrap: wrap;
                            gap: 8px;
                        }
                        
                        .sub-arrow {
                            flex-shrink: 0;
                            opacity: 0.7;
                        }
                    }
                    </style>
                    @endif

                    <p>{!! $tour->getTranslation('content') !!}</p>
                    @if ($attributes)
                        @foreach ($attributes as $attribute)
                            @php

                                $attributeTerms = json_decode($tour->attribute_terms);

                                if (is_array($attributeTerms) && count($attributeTerms) > 0) {
                                
                                    $terms = App\Models\TourAttributeTerm::where('attribute_id', $attribute->id)
                                        ->whereIn('id', $attributeTerms)
                                        ->orderBy('name', 'asc')
                                        ->get();
                                } else {
                                    $terms = collect();
                                }


                            @endphp
                            @if ($terms->count() > 0)
                                <h4>{{ $attribute->getTranslation('name') }}</h4>
                                <ul class="extra-service mb-20">
                                    @foreach ($terms as $term)
                                        <li>
                                            @if ($term->icon)
                                                <i class="{{ $term->icon }}"></i>
                                            @elseif ($term->image)
                                                <img src="{{ asset('uploads/tour/attribute/' . $term->image) }}"
                                                    alt="{{ $term->name }}">
                                            @endif
                                            {{ $term->getTranslation('name') }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    @endif
                    
                    <div class="includ-and-exclud-area mb-20">
                        @if ($includes)
                            <ul>
                                <h4>{{ $tour->include_title ? $tour->include_title : translate('Includes') }}</h4>
                                @forelse ($includes as $include)
                                    @if($include['title'])
                                    <li><i class="bi bi-check-lg"></i>{{ $include['title'] }}</li>
                                    @endif
                                @empty
                                    <h2 class="text-center">{{ translate('No Data Found') }}</h2>
                                @endforelse
                            </ul>
                        @endif
                        @if ($excludes)
                            <ul class="exclud">
                                <h4>{{ $tour->exclude_title ? $tour->exclude_title : translate('Excludes') }}</h4>
                                @forelse ($excludes as $exclude)
                                @if($exclude['title'])
                                    <li><i class="bi bi-x-lg"></i> {{ $exclude['title'] }}</li>
                                    @endif
                                @empty
                                    <h2 class="text-center">{{ translate('No Data Found') }}</h2>
                                @endforelse

                            </ul>
                        @endif
                    </div>

                    @if ($highlights && count($highlights) > 0)
                        <div class="highlight-tour mb-20">
                            <h4>{{ $tour->highlight_title ? $tour->highlight_title : translate('Highlights of the Tour') }}</h4>
                            <ul>
                                @foreach ($highlights as $highlight)
                                @if($highlight['title'])
                                    <li><span><i class="bi bi-check"></i></span> {{ $highlight['title'] }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($itinerary)
                        <h4>{{ $tour->itinerary_title ? $tour->itinerary_title : translate('Itinerary') }}</h4>
                        <div class="accordion tour-plan" id="tourPlan">
                            @foreach ($itinerary as $key => $data)
                            @if($data['title'])
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $key }}">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{ $key }}"
                                            aria-expanded="{{ $key === 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $key }}">
                                            <span>{{ translate('Day') }} {{ $key }} :</span>
                                            {{ $data['title'] }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $key }}"
                                        class="accordion-collapse collapse {{ $key === 1 ? 'show' : '' }}"
                                        aria-labelledby="heading{{ $key }}" data-bs-parent="#tourPlan">
                                        <div class="accordion-body">
                                            <ul>
                                                <li>{{ $data['content'] }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if ($tour->map_lng && $tour->map_lat)
                        <div class="tour-location">
                            <h4>{{ translate('Location Map') }}</h4>
                            <div class="map-area mb-30">
                                <iframe width="300" height="170" frameborder="0" scrolling="no" marginheight="0"
                                    marginwidth="0"
                                    src="https://maps.google.com/maps?q={{ $tour->map_lat }},{{ $tour->map_lng }}&hl=es&z=14&amp;output=embed">
                                </iframe>
                            </div>
                        </div>
                    @endif

                    @if ($faqs)
                        <div class="faq-content-wrap mb-80">
                            <div class="faq-content-title mb-20">
                                <h4>{{ $tour->faq_title ? $tour->faq_title : translate('Frequently Asked & Question') }}</h4>
                            </div>
                            <div class="faq-content">
                                <div class="accordion" id="accordionTravel">
                                    @foreach ($faqs as $key => $faq)
                                    @if($faq['title'])
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="travelheading{{ $key }}">
                                                <button class="accordion-button {{ $key === 1 ? '' : 'collapsed' }}"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#travelcollapse{{ $key }}"
                                                    aria-expanded="{{ $key === 0 ? 'true' : 'false' }}"
                                                    aria-controls="travelcollaps{{ $key }}">
                                                    {{ $faq['title'] }}
                                                </button>
                                            </h2>
                                            <div id="travelcollapse{{ $key }}"
                                                class="accordion-collapse collapse {{ $key === 1 ? 'show' : '' }}"
                                                aria-labelledby="travelheading{{ $key }}"
                                                data-bs-parent="#accordionTravel">
                                                <div class="accordion-body">
                                                    {{ $faq['content'] }}
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (Auth::check() && Auth::user()->role == 1)
                    <div class="review-wrapper">
                        @include('frontend.template-' . $templateId . '.includes.review_area')
                    </div>
                    @endif
                </div>
                <div class="col-xl-4">
                    @include('frontend.template-' . $templateId . '.includes.tour.booking')
                    @include('frontend.template-' . $templateId . '.includes.tour.banner2')
                </div>
            </div>
        </div>
    </div>
    <!-- End Activitis section -->
    @include('frontend.template-' . $templateId . '.includes.review_modal')
@endsection
