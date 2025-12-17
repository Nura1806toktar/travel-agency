@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2>📊 Есептер мен статистика</h2>

        <div class="list-group mt-3">

            <a href="{{ route('reports.toursByCountry') }}" class="list-group-item">
                1. Ел бойынша турлар
            </a>

            <a href="{{ route('reports.toursByPrice') }}" class="list-group-item">
                2. Баға диапазоны бойынша турлар
            </a>

            <a href="{{ route('reports.customersByAddress') }}" class="list-group-item">
                3. Клиенттер мекенжайы бойынша
            </a>

            <a href="{{ route('reports.employeeIncome') }}" class="list-group-item">
                4. Қызметкерлердің кірісі
            </a>

            <a href="{{ route('reports.popularServices') }}" class="list-group-item">
                5. Ең танымал қызмет түрлері
            </a>

            <a href="{{ route('reports.customerHistory', 1) }}" class="list-group-item">
                6. Клиент турларының тарихы
            </a>

            <a href="{{ route('reports.toursOfYear') }}" class="list-group-item">
                7. Ағымдағы жылдағы турлар
            </a>

            <a href="{{ route('reports.lastMinuteTours') }}" class="list-group-item">
                8. Соңғы минуттық турлар
            </a>

            <a href="{{ route('reports.contractsList') }}" class="list-group-item">
                9. Келісімшарттар тізімі
            </a>


            <a href="{{ route('reports.employeeDailyReport') }}" class="list-group-item">
                10. Қызметкердің күндік есебі
            </a>
            <a href="{{ route('reports.full.pdf') }}" class="list-group-item text-danger fw-bold">
                📘 Толық PDF есепті жүктеу
            </a>


        </div>

    </div>
@endsection
