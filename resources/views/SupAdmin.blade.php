@extends('layouts.main')

@section('contenido')
 <!-- Page Heading -->

 <script>const routeMostrarWo = @json(route('datosOrdenes'));
    const updateDatos = @json(route('altaDatos'));
    const routeQualityIssues = @json(route('qualityIssues'));
 </script>
<script src="{{ asset('/dash/js/mostrarWo.js')}}"></script>
<style>
    input[type="number"] {
        width: 65px;
        padding: 4px;

    }
</style>

 <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
                    <div class="row">
                        <!-- Reactive Orders Area -->
                        <div class="card shadow mb-4 col-lg-4">
                            <div class="row">
                                <div class="col-lg-6 mb-2">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{ __('Reactive and Finish Orders')}}</h6>
                                        </div>
                                        <div class="card-body" style="overflow-y: auto; height: 130px;">
                                                    <form action="{{ route('reactivacion_wo') }}" method="GET" >
                                                        <div class='row'>
                                                            <div class="col-lg-5">
                                                                <label for="work_order_reactive">{{ __('Reactivate Work Order') }}</label>
                                                            </div>
                                                            <div class='col-lg-5'>
                                                                <input type="text" class="form-control" name="work_order_reactive" id="work_order_reactive"  maxlength="6"  minlength="6" required >
                                                            </div>
                                                        </div>
                                                    </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{ __('Finish Work Order')}}</h6>
                                        </div>
                                        <div class="card-body" style="overflow-y: auto; height: 130px;">
                                            <form action="{{ route('finalizar_wo') }}" method="GET" >
                                                <div class ='row'>
                                                    <div class="form-group col-lg-5 ">
                                                        <label for="finish_work_order">{{ __('Finish Work Order')}}</label>
                                                    </div>
                                                    <div class='form-group col-lg-5'>
                                                        <input type="text" class="form-control" name="finish_work_order" id="finish_work_order"  maxlength="6"  minlength="3" required >
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{ __('Change Qty')}}</h6>
                                        </div>
                                        <div class="card-body" style="overflow-y: auto; height: 190px;">
                                            <form action="{{ route('change_order_qty') }}" method="GET" >
                                                <div class="row">
                                                    <div class="col-lg-5 mb-4">
                                                        <div >
                                                         <label for="change_qty">{{ __('Work Order')}}</label>
                                                        </div>
                                                        <div >
                                                            <input type="text" class="form-control" name="change_qty" id="change_qty"  maxlength="6"  minlength="3" required >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 mb-4">
                                                        <div >
                                                            <label for="qty_in_order">{{ __('Qty in Order')}}</label>
                                                        </div>
                                                        <div >
                                                            <input type="number" class="form-control " name="qty_in_order" id="qty_in_order"  min="0"  required >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 mb-4">
                                                        <div >
                                                            <button class="submit btn btn-primary"> Enviar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>

                                 <div class="col-lg6 mb-2">
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">{{ __('Change Qty')}}</h6>
                                        </div>
                                        <div class="card-body" style="overflow-y: auto; height: 190px;">
                                            <form action="{{ route('cancel_order') }}" method="GET" >
                                                <div class="row">
                                                    <div class="col-lg-5 mb-4">
                                                        <div >
                                                         <label for="change_qty">{{ __('cancel_order')}}</label>
                                                        </div>
                                                        <div >
                                                            <input type="text" class="form-control" name="cancel_order" id="cancel_order"  maxlength="6"  minlength="3" required >
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 mb-4">
                                                        <div >
                                                            <button class="submit btn btn-primary"> {{ __('Send') }}</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- END Reactive Orders Area -->
                        <!--end reactive orders area-->

                        <!-- Shipping Area -->
                        <div class="card shadow mb-4 col-lg-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Shipping Area</h6>
                            </div>
                                        <div class="card-body" style="overflow-y: auto; height: 360px;">
                                                            <form action="{{ route('excel_calidad')}}" method="GET" >

                                                                <div class="form-group">
                                                                    <label for="text">De fecha:</label>
                                                                    <input type="date" class="form-control" name="de" id="de" required >
                                                                    <span id="errorMessage" style="color: red; display: none;">Weekends are not allowed!</span>
                                                                    <input type="hidden" name="di" id="di">

                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="text">A fecha:</label>
                                                                    <input type="date" class="form-control" name="a" id="a" required>
                                                                    <span id="errorMessage1" style="color: red; display: none;">Weekends are not allowed!</span>
                                                                    <input type="hidden" name="df" id="df">
                                                                </div>
                                                                <input type="submit" class="btn btn-primary"   value="Descargar Excel">
                                                            </form>
                                                            <script>
                                                                document.getElementById('de').addEventListener('change', function() {
                                                                    var de = document.getElementById('de').value;
                                                                    const errorMessage = document.getElementById('errorMessage');
                                                                    const selectedDate = new Date(de);
                                                                        const dayOfWeek = selectedDate.getDay(); // 0 is Sunday, 6 is Saturday

                                                                        if (dayOfWeek === 6 || dayOfWeek === 5) {
                                                                            errorMessage.style.display = 'inline';
                                                                            alert('Weekends are not allowed!');
                                                                            document.getElementById('de').value='';
                                                                        } else {
                                                                            errorMessage.style.display = 'none';
                                                                    deA= de.slice(0,4);
                                                                    dem=de.slice(5,7);
                                                                    deD=de.slice(8,10);
                                                                    de=deD+"-"+dem+"-"+deA+" 00:00";
                                                                    document.getElementById('di').value=de;
                                                                    console.log('De fecha:', de);}
                                                                    });

                                                                document.getElementById('a').addEventListener('change', function() {
                                                                    var a = document.getElementById('a').value;
                                                                    const errorMessage1 = document.getElementById('errorMessage1');
                                                                    const selectedDate1 = new Date(a);
                                                                        const dayOfWeek1 = selectedDate1.getDay(); // 0 is Sunday, 6 is Saturday

                                                                        if (dayOfWeek1 === 6 || dayOfWeek1 === 5) {
                                                                            errorMessage1.style.display = 'inline';
                                                                            alert('Weekends are not allowed!');
                                                                            document.getElementById('a').value='';
                                                                        } else {
                                                                            errorMessage1.style.display = 'none';

                                                                    aA= a.slice(0,4);
                                                                    am=a.slice(5,7);
                                                                    aD=a.slice(8,10);
                                                                    a=aD+"-"+am+"-"+aA+" 23:59";
                                                                    document.getElementById('df').value=a;
                                                                       console.log('A fecha:', a);}
                                                                    });
                                                            </script>


                                            </div>
                        </div>
                        <!-- reportes Area -->
                         <div class="card shadow mb-4 col-lg-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Reportes Generales</h6>
                            </div>
                                        <div class="card-body" style="overflow-y: auto; height: 360px;">
                                            <div class= "row">
                                                <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">Assitence week </label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="1">
                                                                <button type="submit" class="btn btn-primary">Create</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">reporte General</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="2">
                                                                <button type="submit" class="btn btn-primary">Create</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">Vacaciones</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="3">
                                                                <button type="submit" class="btn btn-primary">Create</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">Reacondicionar Datos</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="4">
                                                                <button type="submit" class="btn btn-primary">Make</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">Acciones Correctivas</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="5">
                                                                <button type="submit" class="btn btn-primary">Make</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">Reporte de Maquinas</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="6">
                                                                <button type="submit" class="btn btn-primary">Solicitar</button>

                                                            </form>
                                                </div>
                                                  <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">routings</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="7">
                                                                <button type="submit" class="btn btn-primary">Solicitar</button>

                                                            </form>
                                                </div>
                                                 <div class="col-lg-4 mb-4">
                                                            <form action="{{ route('registrosGenerales')}}" method="GET" >
                                                                <label for="setAddWeek">exceles</label>
                                                                <input type="hidden" name="setAddWeek" id="setAddWeek" value="8">
                                                                <button type="submit" class="btn btn-primary">Solicitar</button>

                                                            </form>
                                                </div>
                                            </div>

                                        </div>
                        </div>
                        <!-- END reportes Area -->
                          <!-- Table and Graph -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">

                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h5 class="m-0 font-weight-bold text-primary">Part Numbers</h5>

                                    <div class="dropdown no-arrow">
                                        <label for="buscarWo" class="form-label">Search</label>
                                        <input type="text" name="buscarWo" id="buscarWo" class="form-control " onchange="mostrarWo(this.value)">
                                    </div>
                                </div>

                                <div class="card-body" style="overflow-y: auto; max-height: 350px;">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>PN</th>
                                                <th>WO</th>
                                                <th>Plannig</th>
                                                <th>pre cut</th>
                                                <th>to be cut</th>
                                                <th>cut</th>
                                                <th>pre term</th>
                                                <th>to be term</th>
                                                <th>term</th>
                                                <th>pre assem</th>
                                                <th>to be assem</th>
                                                <th>asse</th>
                                                <th>pre lomm</th>
                                                <th>to be lomm</th>
                                                <th>loom</th>
                                                <th>pre test</th>
                                                <th>test</th>
                                                <th>pre ship</th>
                                                <th>shipping</th>
                                                <th>eng</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-harness">  </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                          <!-- Table and Graph -->

                    </div>

                    <div class="row">

                       <!-- Vacaciones Area -->
                        <div class="card shadow mb-4 col-lg-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Mover Vacaciones</h6>
                                </div>
                            <div class="form-group" id="agregarVacaciones" >
                                <form action="{{ route('addVacation') }}" method="GET">

                                    <div class="form-row">
                                        <div class="col-md-4 mb-3">
                                            <label for="personalIng">Personal:</label>
                                                <select  class="form-control" name="personalIng" id="personalIng" required>
                                                    <option value="" disabled selected> Select an option</option>
                                                    @foreach ($empleados as $empleado )
                                                    <option value="{{ $empleado->employeeNumber }}">{{ $empleado->employeeName }}</option>
                                                    @endforeach
                                                </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="endDate">Fecha de inicio:</label>
                                            <input type="date" class="form-control" id="endDate" name="endDate" required >

                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="diasT">Dias:</label>
                                            <input type="number" class="form-control" id="diasT" name="diasT" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Agregar</button>
                                </form>
                            </div>

                                <br>
                                <div class="form-group" id="agregarVacaciones" >
                                    <form action="{{ route('removeVacations') }}" method="GET">

                                        <div class="form-row">
                                            <div class="col-md-4 mb-3">
                                                <label for="removePersonal">Personal:</label>
                                                    <select  class="form-control" name="removePersonal" id="removePersonal" required>
                                                        <option value="" disabled selected> Select an option</option>
                                                        @foreach ($empleados as $empleado )
                                                        <option value="{{ $empleado->employeeNumber }}">{{$empleado->employeeNumber}} - {{$empleado->employeeName}}</option>
                                                        @endforeach
                                                    </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="remover">Fecha que se removera:</label>
                                                <input type="date" class="form-control" id="remover" name="remover" required >

                                            </div>

                                        </div>
                                        <button type="submit" class="btn btn-danger">Quitar</button>
                                    </form>
                                </div>
                        </div>
                         <!-- END Vacaciones Area -->

                        <div class="col-xl-5 col-lg-7">
                            <div class="card shadow mb-4">
                                    <!-- Card scaneer -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h5 class="m-0 font-weight-bold text-primary">Production Records </h5>

                                </div>

                                <div class="card-body" style="overflow-y: auto; height: 350px;">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>PN</th>

                                                <th>WO</th>
                                                <th>Qty</th>
                                                <th>Tiempo</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-retiradas">  </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <!-- AREAS -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold text-primary">Quality issue(FTQ: <span id="tftq"></span>)</h5>
                                </div>
                                <div class="card-body" style="overflow-y: auto; height: 360px;">
                                    <div style="text-align: center">
                                    <h3>Testing   OK: <span id="tok"></span> NG: <span id="tng"></span> </h3>
                                    </div>
                                    <hr>
                                    <div>
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                  <th>Issue code</th>
                                                  <th>Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table-ftq">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column 2 -->

                        <div class="col-lg-8 mb-4">
                            <!-- AREAS -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold text-primary">Pull Test</h5>
                                </div>
                                <div class="card-body" style="overflow-y: auto; height: 360px;">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                               <th>Date</th>
                                               <th>PN</th>
                                               <th>AWG</th>
                                               <th>Pressure</th>
                                               <th>Applicated form</th>
                                               <th>Terminal</th>
                                               <th>Operatior</th>
                                               <th>Quality</th>
                                               <th>Result</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-pulltest">  </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-4" style="max-width: 60%">
                            <!-- AREAS -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                     <div class="row">
                                        <div class="col-md-5">
                                    <h5 class="m-0 font-weight-bold text-primary">Quality issues</h5>
                                        </div>
                                        <div class="col-md-7">
                                               <div class="row" id="fechasQuality">
                                                    <div class="col-md-6">
                                                        <label for="fechasQuality" class="form-label">Set date</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                    <input type="date" name="fechasQuality" id="fechasQuality" class="form-control "  onchange="cambiofecha()">
                                                    </div>
                                                </div>
                                            <div class="row" id="searchQualityIssues" style="display:none;">
                                                    <div class="col-md-8">
                                                        <label for="PartNumQuality" class="form-label">Search by Part Number</label>
                                                    </div>
                                                    <div class="col-md-4">
                                                    <input type="text" name="PartNumQuality" id="PartNumQuality" class="form-control " placeholder="Search by Part Number" onchange="mostrarQualityIssues(this.value)">
                                                    </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                                <div class="card-body" style="overflow-y: auto; height: 360px;" >
                                    <div class="row" >
                                        <div id="table-qualityIssues"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                       <!-- <div class="col-lg-6 mb-4" style="max-width: 33.33%">
                             AREAS
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold text-primary">Table of Works </h5>
                                </div>
                                <div class="card-body" style="overflow-y: auto; height: 360px;" id="tableChange">
                                    <div class="row" >


                                    </div>
                                </div>
                            </div>
                        </div>-->
                        <div class="col-lg-6 mb-4" style="max-width: 40%">
                            <!-- AREAS -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h5 class="m-0 font-weight-bold text-primary">{{ __('Add cutting goal')}} </h5>
                                </div>
                                <div class="card-body" style="overflow-y: auto; height: 360px;" >
                                    <form action="{{ route('Add_cort_perDay') }}" method="GET">
                                        <div class="row">
                                            <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m1">M1</label>
                                                <input type="number" class="form-control" id="m1" name="m1" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m2">M2</label>
                                                <input type="number" class="form-control" id="m2" name="m2" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m3">M3</label>
                                                <input type="number" class="form-control" id="m3" name="m3" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m4">M4</label>
                                                <input type="number" class="form-control" id="m4" name="m4" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m5">M5</label>
                                                <input type="number" class="form-control" id="m5" name="m5" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m6">M6</label>
                                                <input type="number" class="form-control" id="m6" name="m6" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="m7">M7</label>
                                                <input type="number" class="form-control" id="m7" name="m7" value="0" min="0" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="fecha_de_trabajo">{{__('Work date')}}</label>
                                                <input type="date" class="form-control" id="fecha_de_trabajo" name="fecha_de_trabajo" required>
                                            </div>
                                             <div class="col-lg-3 mt-2">
                                                <label class="form-control" id="shift">{{__('Shift')}}</label>
                                                <select class="form-control" id="shift" name="shift" required>
                                                    <option value="1">{{ __('firstShift') }}</option>
                                                    <option value="2">{{ __('secondShift') }}</option>
                                                </select>
                                            </div>
                                             <div class="col-lg-4 mt-3">
                                                 <label ></label>
                                                <button class="btn btn-primary submit">{{ __('Save') }}</button>
                                            </div>
                                        </div>

                                    </form>


                                </div>
                            </div>
                        </div>
                </div>


                    @endsection
