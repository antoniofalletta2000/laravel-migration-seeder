<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel migration seeder</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    {{-- @dd($trains) --}}
    <div class="d-flex justify-content-center mt-3">
        <h1>TRENI IN PARTENZA OGGI {{ now()->format('Y-m-d') }}</h1>
    </div>
    <div class="container">
        <div class="row row-cols-1 row-cols-md-3">

            @foreach ($trains as $train)
                @if ($train->data === now()->format('Y-m-d'))
                    <div class="col p-2">
                        <div class="card h-100">
                            @if ($train->in_orario === 1 && $train->confermato === 1)
                                <div class="d-flex justify-content-center pt-2">
                                    <h1 class="text-success">In Orario</h1>
                                </div>
                            @elseif ($train->in_orario === 0)
                                <div class="d-flex justify-content-center pt-2">
                                    <h1 class="text-danger">In Ritardo</h1>
                                </div>
                            @else
                                <div class="d-flex justify-content-center pt-2">
                                    <h1 class="warning">ATTENZIONE</h1>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between pt-4 px-3">
                                <p class="text-primary">{{ $train->azienda }}</p>
                                <p class="text-danger">{{ $train->codice_treno }}</p>
                            </div>

                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex flex-column">
                                        <h5>Partenza</h5>
                                        <h3 class="fw-bold">{{ $train->stazione_di_partenza }}</h3>
                                        <p>{{ $train->orario_di_partenza }}</p>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h5>Arrivo</h5>
                                        <h3 class="fw-bold">{{ $train->stazione_di_arrivo }}</h3>
                                        <p>{{ $train->orario_di_arrivo }}</p>
                                    </div>

                                </div>

                            </div>
                            @if ($train->confermato === 1)
                                <div class="d-flex justify-content-center pt-2">
                                    <h1 class="text-success">Confermato</h1>
                                </div>
                            @else
                                <div class="d-flex justify-content-center pt-2">
                                    <h1 class="text-danger">Annullato</h1>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>
</body>

</html>
