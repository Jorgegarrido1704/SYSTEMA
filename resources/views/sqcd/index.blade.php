@extends('layouts.main')

@section('contenido')
 <!-- Page Heading -->
 <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>

 <div class="row text-center mb-4">
    <!--
     --- Q ---
    -->
    <div class="col-xl-3 col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0 d-flex flex-row">
            <div class="card-header bg-primary text-white font-weight-bold py-5">
               <h2 class="display-2 font-weight-bold text-white mb-0 align-items-center">S</h2>
            </div>
         
            <div class="card-body d-flex  justify-content-center py-5">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <h2 class="display-6 font-weight-bold text-dark mb-0">{{ __('Safety') }}</h2>
                    </div>
                    <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Accidents') }}</h4>
                        <h6 class="display-6 font-weight-bold text-dark mb-1"> {{ __('Goal') }} 0</h6>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 0</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Findings') }}</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 4 </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--
     --- Q ---
    -->
    <div class="col-xl-3 col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0 d-flex flex-row">
            <div class="card-header bg-primary text-white font-weight-bold py-5">
               <h2 class="display-2 font-weight-bold text-white mb-0 align-items-center">Q</h2>
            </div>
         
            <div class="card-body d-flex  justify-content-center py-5">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <h2 class="display-6 font-weight-bold text-dark mb-0">{{ __('Quality') }}</h2>
                    </div>
                    <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('FTQ') }}</h4>
                        <h6 class="display-6 font-weight-bold text-dark mb-1"> {{ __('Goal') }} > 98.0%</h6>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 0</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Findings') }}</h4>
                        <h6 class="display-6 font-weight-bold text-dark mb-1"> {{ __('Customer Complaints') }} 0</h6>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 4 </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>
     <!--
     --- C ---
    -->
    <div class="col-xl-3 col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0 d-flex flex-row">
            <div class="card-header bg-primary text-white font-weight-bold py-5">
               <h2 class="display-2 font-weight-bold text-white mb-0 align-items-center">C</h2>
            </div>
         
            <div class="card-body d-flex  justify-content-center py-5">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <h2 class="display-6 font-weight-bold text-dark mb-0">{{ __('Cost') }}</h2>
                    </div>
                    <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Scrap') }} (MXN)</h4>
                         <h6 class="display-6 font-weight-bold text-dark mb-1"> {{ __('Goal') }} < $7,500</h6>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> $2,460</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Over Time') }}</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 4 </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>
     <!--
     --- D ---
    -->
    <div class="col-xl-3 col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0 d-flex flex-row">
            <div class="card-header bg-primary text-white font-weight-bold py-5">
               <h2 class="display-2 font-weight-bold text-white mb-0 align-items-center">D</h2>
            </div>
         
            <div class="card-body d-flex  justify-content-center py-5">
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <h2 class="display-6 font-weight-bold text-dark mb-0">{{ __('Deliver on Time') }}</h2>
                    </div>
                    <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Plan Adherence') }}</h4>
                        <h6 class="display-6 font-weight-bold text-dark mb-1"> {{ __('Goal') }} < $7,500</h6>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 0</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-dark mb-0"> {{ __('Findings') }}</h4>
                    </div>
                        <div class="col-md-6">
                        <h4 class="display-6 font-weight-bold text-primary mb-0"> 4 </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>


 </div>



@endsection
