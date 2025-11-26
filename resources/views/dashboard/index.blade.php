@extends('layouts.admin')

{{-- Page Title in Browser Tab --}}
@section('title', 'Dashboard')

{{-- Page Heading --}}
@section('page-title', 'Dashboard')

{{-- Breadcrumb --}}
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
@endsection

{{-- Main Content --}}
@section('content')
    {{-- counts --}}
    <div class="row">
        {{-- General Practitioners --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ number_format($generalPractitioners) }}</h3>
                    <p>General Practitioners</p>
                </div>
                <i class="small-box-icon bi bi-person-badge"></i>
                <a href="{{ route('practitioners.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                </a>
            </div>
        </div>
        {{-- Specialists Practitioners --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ number_format($specialistPractitioners) }}</h3>
                    <p>Specialists</p>
                </div>
                <i class="small-box-icon bi bi-mortarboard"></i>
                <a href="{{ route('practitioners.index') }}"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                </a>
            </div>
            <!--end::Small Box Widget 1-->
        </div>
        {{-- Successful Verifications --}}
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ number_format($successfulVerifications) }}</h3>
                    <p>Successful Verification(s)</p>
                </div>
                <i class="small-box-icon bi bi-check-circle"></i>
                <a href="{{ url('/verify') }}"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                </a>
            </div>
            <!--end::Small Box Widget 1-->
        </div>
        {{-- Failed Verifications --}}
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget 1-->
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ number_format($failedVerifications) }}</h3>
                    <p>Failed Verification(s)</p>
                </div>
                <i class="small-box-icon bi bi-x-circle"></i>
                <a href=" {{ url('/verify') }}"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                </a>
            </div>
            <!--end::Small Box Widget 1-->
        </div>
    </div>
    <div class="row">
        {{-- chart example1 (practitioner distribution summary) --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div id="practitioner-chart"></div>
                </div>
            </div>
        </div>
        {{-- chart example2 (verification summary) --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div id="verification-chart"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        {{-- chart example3 (specialist distribution) --}}
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div id="specialist-chart"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Page-specific Scripts --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        var practitionerDistribution = {
            chart: {
                type: 'pie',
                height: 350,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                }
            },
            title: {
                text: "Practitioner Distribution",
                align: "center",
                margin: 20,
                style: {
                fontSize: "18px",
                fontWeight: "bold"
                }
            },
            series: {!! json_encode(array_values($practitionerDistributionByStatus)) !!},
            labels: {!! json_encode(array_keys($practitionerDistributionByStatus)) !!},
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }],
            legend: {
                position: 'right',
                offsetY: 0
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " items";
                    }
                }
            }
        };

        var practitionerChart = new ApexCharts(
            document.querySelector("#practitioner-chart"),
            practitionerDistribution
        );

        practitionerChart.render();


        // Specialist Distribution Chart
        var verificationSummary = {
            chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                }
            },
            title: {
                text: "Verification Summary (12 Months)",
                align: "center",
                margin: 20,
                style: {
                fontSize: "18px",
                fontWeight: "bold"
                }
            },
            series: [{
                name: 'Verifications',
                data: {!! json_encode(array_values($verificationSummary)) !!}
            }],
            xaxis: {
                categories: {!! json_encode(array_keys($verificationSummary)) !!}
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " verifications";
                    }
                }
            }
        };
        var verificationChart = new ApexCharts(
            document.querySelector("#verification-chart"),
            verificationSummary
        );

        verificationChart.render();

        // Specialist Distribution Chart
        var specialistDistribution = {
            chart: {
                type: 'bar',
                height: 450,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                }
            },
            title: {
                text: "Specialist Distribution",
                align: "center",
                margin: 20,
                style: {
                fontSize: "18px",
                fontWeight: "bold"
                }
            },
            series: [{
                name: 'Practitioners',
                data: {!! json_encode(array_values($specialistDistributionBySpeciality)) !!}
            }],
           xaxis: {
        categories: {!! json_encode(array_keys($specialistDistributionBySpeciality)) !!},
        labels: {
            rotate: -90,
            style: {
                fontSize: '12px'
            }
        }
    },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " practitioners";
                    }
                }
            }
        };
        var specialistChart = new ApexCharts(
            document.querySelector("#specialist-chart"),
            specialistDistribution
        );

        specialistChart.render();   
    </script>
@endpush
