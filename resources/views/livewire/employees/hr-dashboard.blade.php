<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="HR Dashboard">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Hr Dashboard" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base class="g-2">
        <div class="row" style="margin-left: 20px;margin-top:15px">
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="genderChart" width="300px" height="300px"></canvas>
                </div>
            </div>
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="typeOfEmploymentChart"></canvas>
                </div>
            </div>
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="departmentChart" height="300px"></canvas>
                </div>
            </div>

        </div>
        <div class="row mt-4" style="margin-left: 20px;">
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="serviceYearsChart"></canvas>
                </div>
            </div>
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="ageGroupChart" height="300px"></canvas>
                </div>
            </div>
            <div class="col-md-3 card hr-card">
                <h4>Upcoming Birth Days</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>Name</th>
                        <th>Date</th>
                    </x-slot>
                    <x-slot:tbody>
                        @foreach ($upcomingBirthDays as $record)
                            <tr>
                                <td>{{ $record->name }} {{ $record->surname }}</td>
                                <td>{{ \Carbon\Carbon::parse($record->birthDate)->toDateTimeString() }}</td>

                            </tr>
                        @endforeach
                    </x-slot:tbody>
                </x-data.table>
            </div>
        </div>
        <div class="row mt-4" style="margin-left: 20px;">
            <div class="col-md-6 card hr-card" style="margin-right:24px">
                <h4>Currently on Leave</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>Name</th>
                        <th>Days Taken</th>
                        <th>End Date</th>
                    </x-slot>
                    <x-slot:tbody>
                        @foreach ($currentlyOnLeave as $record)
                            <tr>
                                <td>{{ $record->employee }}</td>
                                <td>{{ $record->no_of_days }}</td>
                                <td>{{ \Carbon\Carbon::parse($record->end_date)->toDateTimeString() }}</td>
                            </tr>
                        @endforeach
                    </x-slot:tbody>
                </x-data.table>
            </div>
            <div class="col-md-3 card hr-card" style="margin-right:24px">
                <div wire:ignore>
                    <canvas id="employeeStatusChart" height="300px"></canvas>
                </div>
            </div>
        </div>
    </x-card.base>

    @assets
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endassets

    @script
        <script>
            const ctx_service_years = document.getElementById('serviceYearsChart');
            const serviceYearsData = $wire.service_years_data;

            new Chart(ctx_service_years, {
                type: 'pie',
                data: {
                    labels: Object.keys(serviceYearsData),
                    datasets: [{
                        data: Object.values(serviceYearsData),
                        backgroundColor: [
                                "rgba(0,128,128)", "rgba(255,20,147)", "rgba(0,0,128)", "rgba(0,128,0)",
                                "rgba(128,0,0)", "rgba(255,0,0)", "rgba(218,112,214)", "rgba(70,130,180)"

                                // Add more colors as needed
                            ]

                            ,
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false // Hide the legend
                        },
                        title: {
                            display: true,
                            text: 'Employees By Service Years',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        },
                    },
                }

            });
            const ctx_gender = document.getElementById('genderChart');
            const genderData = $wire.genderData;


            new Chart(ctx_gender, {
                type: 'pie',
                data: {
                    labels: Object.keys(genderData),
                    datasets: [{
                        data: Object.values(genderData),
                        backgroundColor: [
                            "#1f77b4", "#ff69b4", "#9467bd",

                            // Add more colors as needed
                        ],
                        borderWidth: 1,
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false // Hide the legend
                        },
                        title: {
                            display: true,
                            text: 'Employees By Gender',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        },
                        datalabels: {
                            color: '#fff', // Color of the labels
                            display: true,
                            formatter: (value, ctx) => {
                                let label = ctx.chart.data.labels[ctx.dataIndex];
                                return label + ': ' + value;
                            }
                        },
                    }
                }
            });


            const ctx_age_group = document.getElementById('ageGroupChart');
            const age_groups_data = $wire.age_groups_data;

            new Chart(ctx_age_group, {
                type: 'bar',
                data: {
                    labels: Object.keys(age_groups_data),
                    datasets: [{
                        label: 'Age Group',
                        data: Object.values(age_groups_data),
                        backgroundColor: [
                            "rgba(0,128,128)", "rgba(255,20,147)", "rgba(0,0,128)", "rgba(0,128,0)",
                            "rgba(128,0,0)", "rgba(255,0,0)", "rgba(218,112,214)", "rgba(70,130,180)"
                            // Add more colors as needed
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        title: {
                            display: true,
                            text: 'Employees By Age Group',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        },
                        legend: {
                            display: false // Hide the legend
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            min: 0,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });


            const ctx_contract = document.getElementById('typeOfEmploymentChart');
            const contractData = $wire.contract_data;


            new Chart(ctx_contract, {
                type: 'pie',
                data: {
                    labels: Object.keys(contractData),
                    datasets: [{
                        data: Object.values(contractData),
                        backgroundColor: [
                            '#2ecc40', '#ff4136', '#2ecc40',

                            // Add more colors as needed
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false // Hide the legend
                        },
                        title: {
                            display: true,
                            text: 'Employees By Contract Type',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        },
                    }
                }
            });

            const ctx_department = document.getElementById('departmentChart');
            const departmentData = $wire.department_data;


            new Chart(ctx_department, {
                type: 'bar',
                data: {
                    labels: Object.keys(departmentData), // Use department names as labels
                    datasets: [{
                        label: 'Department', // Initial label, will be overridden by the dynamic label
                        data: Object.values(departmentData).map(value => Math.max(1, Math.round(value))),
                        backgroundColor: [
                            "rgba(0,128,128)", "rgba(255,20,147)", "rgba(0,0,128)", "rgba(0,128,0)",
                            "rgba(128,0,0)", "rgba(255,0,0)", "rgba(218,112,214)", "rgba(70,130,180)"
                            // Add more colors as needed
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false // Hide the legend
                        },
                        title: {
                            display: true,
                            text: 'Employees By Department',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        }
                    }

                    ,
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            min: 0, // Start from 1
                            ticks: {
                                stepSize: 1 // Display only integer values
                            },
                        }
                    }
                }
            });

            const status_ctx = document.getElementById('employeeStatusChart');
            new Chart(status_ctx, {
                type: 'pie',
                data: {
                    labels: ['Active', 'Disabled'], // Use department names as labels
                    datasets: [{
                        label: 'Employee Status', // Initial label, will be overridden by the dynamic label
                        data: [@json($activeCount), @json($deactivatedCount)],
                        backgroundColor: [
                            "rgba(0,128,128)", "rgba(255,20,147)", "rgba(0,0,128)", "rgba(0,128,0)",
                            "rgba(128,0,0)", "rgba(255,0,0)", "rgba(218,112,214)", "rgba(70,130,180)"
                            // Add more colors as needed
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false // Hide the legend
                        },
                        title: {
                            display: true,
                            text: 'Active versus Disabled Employees',
                            padding: {
                                top: 10,
                                bottom: 30
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            min: 0, // Start from 1
                            ticks: {
                                stepSize: 1 // Display only integer values
                            },
                        }
                    }
                }
            });
        </script>
    @endscript
</x-layouts.page>
