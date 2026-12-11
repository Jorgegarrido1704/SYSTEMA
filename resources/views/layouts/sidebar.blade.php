<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon rotate-n-15">

        </div>
        <div class="sidebar-brand-text mx-3">CVTS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    @if (!empty($cat))

        @if ($cat == 'Admin')
            <li class="nav-item active">
                <a class="nav-link" href="#">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span class="PO" id="PO">Order register</span></a>
                <ul class="submenu" id="submenu">
                    <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('po') }}">Set Po</a>
                    </li>
                    <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('label') }}">Print
                            Labels</a></li>
                </ul>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="#">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Requirements</span></a>
                <ul class="submenu" id="submenu">
                    <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('po') }}">Set Po</a>
                    </li>
                    <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('po') }}">Set Po</a>
                    </li>
                    <li class="submenu" id="submenu">Print Barcode</li>
                    <li class="submenu" id="submenu">Print Labels</li>
                </ul>
            </li>
        @endif


        <li class="nav-item active">
            @if ($cat == 'junta')
                <a class="nav-link" href="/juntas">
                @elseif($cat == 'RRHH')
                    <a class="nav-link" href="/RRHH">
                    @elseif($cat == 'plan')
                        <a class="nav-link" href="/planing">
                        @elseif($cat == 'cali')
                            <a class="nav-link" href="/calidad">
                            @elseif($cat == 'nurse')
                                <a class="nav-link" href="/salud">
                                @elseif($cat == 'inge')
                                    <a class="nav-link" href="/ing">
                                    @elseif($cat == 'SupAdmin')
                                        <a class="nav-link" href="/SupAdmin">
                                            @elseif($cat == 'mante')
                                                 <a class="nav-link" href="/mantainence">
                                                @elseif($cat == 'herra')
                                                    <a class="nav-link" href="/herramentales">
                                                    @else
                                                        <a class="nav-link" href="/general">
            @endif
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>{{__('Home')}}</span></a>
            <ul class="submenu" id="submenu">
                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('index_junta') }}">{{ __('Sales') }}</a>
                </li>
                <li class="submenu" id="submenu"><a style="color:white;"
                        href="{{ route('calidad_junta') }}">{{ __('Quality') }}</a></li>
                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('ing_junta') }}"
                        onmouseover=showEng();>{{ __('engineering') }}</a>
                        @if($cat=='inge' || $value=='Admin')
                    <ul class="submenu" id="engsub" style="display:none;">
                        @if($value == 'Nancy A' || $value == 'Jesus_C' || $value == 'Admin' || $value == 'Isabel E' || $value == 'Martin A' || $value == 'Rafael R')
                            <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('UpdateWorkFiles') }}">{{ __('UpdateWorkFiles') }}</a></li>
                        @endif
                        @if($value == 'Nancy A' || $value == 'Jesus_C' || $value == 'Admin' || $value == 'Isabel E' ||
                        $value == 'Paola S' || $value == 'Jose Luis' || $value == 'Rafael R')
                        <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('workState') }}">{{ __('Work Scheduled') }}</a></li>
                        <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('ganttGraph') }}">{{ __('Gantt Work Graph') }}</a></li>
                        @endif

                        <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('graffWorksEng') }}">{{ __('Engineer Scheduleeng') }}</a>
                        </li>
                    </ul>
                        @endif
                </li>
                        @if(  $value == 'Admin' || $value == 'Jose Luis' || $value == 'Bruno P' )
                            <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('pruebasElecticas') }}"
                                onmouseover=showPE();>{{ __('Electrical Tests') }}</a></li>
                            <ul class="submenu" id="PE" style="display:none;">
                                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('calendarizacion_pruebas_electricas') }}">{{ __('Electrical Tests Calendar') }}</a></li>
                            </ul>
                        @endif

                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('rhDashBoard') }}"
                    onmouseover=showRRHH();>{{ __('HR') }}</a></li>
                     <ul class="submenu" id="RRHH" style="display:none;">
                        @if($value=='Admin' || $cat=='RRHH')
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('rrhhDashBoard') }}">{{ __('Assistance') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('relogChecador') }}">{{ __('Log check') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('datosPersonal') }}">{{ __('Personal Data') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('rhvacations') }}">{{ __('Vacations') }}</a></li>
                        @endif
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('personalShift') }}">{{ __('Personal Shift') }}</a></li>
                    </ul>

                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('seguimientos') }}"
                    onmouseover=showProduction();>{{ __('Production States') }}</a>
                    <ul class="submenu" id="production" style="display:none;">
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('litas_reg') }}">{{ __('Search Info') }}</a></li>

                        @if($value=='Admin')
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('cutAndTerm') }}">{{ __('Cut & Terminals') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="#">{{ __('Assembly & Looming') }}</a></li>

                        @endif
                    </ul>
                </li>

                 <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('vsm_schedule') }}"
                    onmouseover=showSchedule();>{{ __('FUTURE STATE MAP') }}</a>
                    <ul class="submenu" id="schedule" style="display:none;">
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('timeLine') }}">{{ __('Time Study') }}</a></li>
                         <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('index_schedule') }}">{{ __('Plan in CVTS') }}</a></li>
                         <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('simulacion_index') }}">{{ __('Simulation') }}</a></li>
                         <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('schedule_corte') }}">{{ __('Schedule Assembly') }}</a></li>
                         <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('schedule_ensamble') }}">{{ __('Schedule Cutting') }}</a></li>

                    </ul>
                </li>


                 <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('herramentales.index') }}"
                    onmouseover=showHerramentales();>{{ __('Toolings') }}</a>

                    <ul class="submenu" id="herramentales" style="display:none;">
                         @if($value=='Admin' || $cat=='herra')
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('toolingMaintenance') }}">{{ __('Toolings Maintenance') }}</a></li>
                    <!--    <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('calendarizacion_herrmentales') }}">{{ __('Calendar Crimpers') }}</a></li> -->
                        @endif
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('toolingAnalysis') }}">{{ __('Toolings Analysis') }}</a></li>

                    </ul>

                </li>

                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('rrhhDashBoard') }}">{{ __('Assistance') }}</a></li>
                <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('Pendings.index') }}">{{ __('Pendings') }}</a></li>
                 <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('vacations') }}">{{ __('Vacations') }}</a></li>
                  <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('accionesCorrectivas.index') }}" onmouseover=showAcciones();>
                    {{ __('Corrective Actions') }}</a>
                    <ul class="submenu" id="acciones" style="display:none;">
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('accionesCorrectivas.estadisticasAcciones') }}">{{ __('Statistics Corrective Actions') }}</a></li>
                    </ul>
                </li>

                @if($value=='Valeria P' || $value=='Admin' || $value=='Jose Luis' || $value=='Bruno P' )
                <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('testingMaterialRequeriment') }}">{{ __('Requeriment Materials Testing') }}</a></li>
                @endif
                 <li class="submenu" id="submenu"><a style="color:white;" href="#"
                    onmouseover=showStatistic();>{{ __('Statistics') }}</a>

                    <ul class="submenu" id="statistic" style="display:none;">
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('corte.indexCorte') }}">{{ __('Terminals Info') }}</a></li>
                        <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('juntas.npi') }}">{{ __('NPI') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('toolingAnalysis') }}">{{ __('Toolings Analysis') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('chart.index') }}">{{ __('Cutting Machine') }}</a></li>
                        <li class="submenu" id="submenu"><a style="color:white;" href="{{ route('oee.indexEoo') }}">{{ __('OEE') }}</a></li>

                    </ul>
                </li>
                @if( $value=='Admin'  )
                <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('calidad') }}">{{ __('Quality') }}</a></li>
                <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('planning') }}">{{ __('planning') }}</a></li>
                @endif
                 @if( $value=='Admin' || $value == 'Jorge G' || $value =='Carlos R' || $value == 'Jose Luis' || $value == 'Bruno P'  )
                <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('auditorias.cvts_orders') }}">{{ __('CVTS Orders Audit') }}</a></li>
                 @endif
                 <li class="submenu" id="engsub"><a style="color:white;" href="{{ route('sqcd.index') }}">{{ __('SQCD') }}</a></li>

            </ul>
        </li>



    @endif

</ul>
<script>
    function showStatistic() {
        var statisticMenu = document.getElementById("statistic");
        if (statisticMenu.style.display === "none" || statisticMenu.style.display === "") {
            statisticMenu.style.display = "block";
        } else {
            statisticMenu.style.display = "none";
        }
    }
    function showPE() {
        var statisticMenu = document.getElementById("PE");
        if (statisticMenu.style.display === "none" || statisticMenu.style.display === "") {
            statisticMenu.style.display = "block";
        } else {
            statisticMenu.style.display = "none";
        }
    }
    function showProduction() {
        var productionMenu = document.getElementById("production");
        if (productionMenu.style.display === "none" || productionMenu.style.display === "") {
            productionMenu.style.display = "block";
        } else {
            productionMenu.style.display = "none";
        }
    }
    function showEng() {
        var engMenu = document.getElementById("engsub");
        if (engMenu.style.display === "none" || engMenu.style.display === "") {
            engMenu.style.display = "block";
        } else {
            engMenu.style.display = "none";
        }
    }
    function showSchedule() {
        var engMenu = document.getElementById("schedule");
        if (engMenu.style.display === "none" || engMenu.style.display === "") {
            engMenu.style.display = "block";
        } else {
            engMenu.style.display = "none";
        }
    }
    function showHerramentales() {
          var engMenu = document.getElementById("herramentales");
        if (engMenu.style.display === "none" || engMenu.style.display === "") {
            engMenu.style.display = "block";
        } else {
            engMenu.style.display = "none";
        }
    }
    function showRRHH() {
          var engMenu = document.getElementById("RRHH");
        if (engMenu.style.display === "none" || engMenu.style.display === "") {
            engMenu.style.display = "block";
        } else {
            engMenu.style.display = "none";
        }
    }
    function showAcciones() {
          var engMenu = document.getElementById("acciones");
        if (engMenu.style.display === "none" || engMenu.style.display === "") {
            engMenu.style.display = "block";
        } else {
            engMenu.style.display = "none";
        }
    }
</script>
