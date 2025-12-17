<?php

namespace App\Http\Controllers;

use App\Models\{Tour, Client, Employee, Service, Contract};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class ReportController extends Controller
{
    public function fullReportPdf()
    {
        $stats = [
            'clients' => \DB::table('clients')->count(),
            'employees' => \DB::table('employees')->count(),
            'tours' => \DB::table('tours')->count(),
            'contracts' => \DB::table('contracts')->count(),
            'income' => \DB::table('contracts')->sum('total_price'),
        ];

        // Ең танымал 5 қызмет
        $popularServices = \DB::table('contract_service')
            ->join('services', 'contract_service.service_id', '=', 'services.id')
            ->select('services.name', \DB::raw('COUNT(contract_service.id) as usage_count'))
            ->groupBy('services.name')
            ->orderByDesc('usage_count')
            ->limit(5)
            ->get();

        // Елдер бойынша тур саны
        $toursByCountry = \DB::table('tours')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->select('countries.name', \DB::raw('COUNT(tours.id) as total'))
            ->groupBy('countries.name')
            ->orderBy('total', 'desc')
            ->get();

        // Соңғы минуттық турлар
        $lastMinute = \DB::table('contracts')
            ->join('tours', 'contracts.tour_id', '=', 'tours.id')
            ->select('contracts.*', 'tours.start_date')
            ->get()
            ->filter(function ($item) {
                $created = \Carbon\Carbon::parse($item->created_at);
                $start = \Carbon\Carbon::parse($item->start_date);
                return $created->diffInDays($start, false) <= 3;
            });

        $pdf = \PDF::loadView('reports.pdf.full_report', compact(
            'stats',
            'popularServices',
            'toursByCountry',
            'lastMinute'
        ));

        return $pdf->download('full_report.pdf');
    }

    public function lastMinuteTours(Request $request)
    {
        $date = $request->input('date');

        if (!$date) {
            return view('reports.last_minute', ['result' => collect()]);
        }

        $selectedDate = \Carbon\Carbon::parse($date);

        $contracts = \DB::table('contracts')
            ->join('tours', 'contracts.tour_id', '=', 'tours.id')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->join('cities', 'tours.city_id', '=', 'cities.id')
            ->join('clients', 'contracts.client_id', '=', 'clients.id')
            ->select(
                'contracts.*',
                'tours.start_date',
                'countries.name as country',
                'cities.name as city',
                'clients.full_name as client'
            )
            ->get();

        $result = collect();

        foreach ($contracts as $contract) {
            $created = \Carbon\Carbon::parse($contract->created_at);
            $start   = \Carbon\Carbon::parse($contract->start_date);

            $daysLeft = $created->diffInDays($start, false);

            // Функция дәл таңдалған күн бойынша жұмыс істейді
            if ($created->isSameDay($selectedDate) && $daysLeft <= 3 && $daysLeft >= 0) {
                $result->push($contract);
            }
        }

        return view('reports.last_minute', compact('result'));
    }



    public function toursOfYear(Request $request)
    {
        $year = $request->input('year', date('Y'));

        $tours = \DB::table('tours')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->join('cities', 'tours.city_id', '=', 'cities.id')
            ->join('hotels', 'tours.hotel_id', '=', 'hotels.id')
            ->whereYear('tours.start_date', $year)
            ->select(
                'tours.*',
                'countries.name as country',
                'cities.name as city',
                'hotels.name as hotel'
            )
            ->orderBy('tours.start_date')
            ->get();

        return view('reports.tours_year', compact('tours', 'year'));
    }

    public function employeeDailyReport(Request $request)
    {
        $employees = \App\Models\Employee::orderBy('full_name')->get();

        $employeeId = $request->input('employee_id');
        $period = $request->input('period', 'day');  // day / week / month
        $date = $request->input('date');

        $contracts = collect();
        $totalIncome = 0;

        if ($employeeId && $date) {

            $query = \DB::table('contracts')
                ->where('employee_id', $employeeId);

            // Фильтр период бойынша
            if ($period === 'day') {
                $query->whereDate('created_at', $date);
            }
            elseif ($period === 'week') {
                $query->whereBetween('created_at', [
                    \Carbon\Carbon::parse($date)->startOfWeek(),
                    \Carbon\Carbon::parse($date)->endOfWeek()
                ]);
            }
            elseif ($period === 'month') {
                $query->whereYear('created_at', \Carbon\Carbon::parse($date)->year)
                    ->whereMonth('created_at', \Carbon\Carbon::parse($date)->month);
            }

            $contracts = $query->get();
            $totalIncome = $contracts->sum('total_price');
        }

        return view('reports.employee_daily', compact(
            'employees', 'employeeId', 'date', 'period', 'contracts', 'totalIncome'
        ));
    }

    public function contractsList()
    {
        $contracts = \DB::table('contracts')
            ->join('clients', 'contracts.client_id', '=', 'clients.id')
            ->join('employees', 'contracts.employee_id', '=', 'employees.id')
            ->select(
                'contracts.id',
                'clients.full_name as client',
                'employees.full_name as employee',
                'contracts.total_price',
                'contracts.created_at'
            )
            ->orderBy('contracts.id')
            ->get();

        return view('reports.contracts_list', compact('contracts'));
    }

    public function contractReport($id)
    {
        // Келісімшарт дерегі + тур + ел/қала/қонақ үй + қызметкер
        $contract = \DB::table('contracts')
            ->join('clients', 'contracts.client_id', '=', 'clients.id')
            ->join('employees', 'contracts.employee_id', '=', 'employees.id')
            ->join('tours', 'contracts.tour_id', '=', 'tours.id')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->join('cities', 'tours.city_id', '=', 'cities.id')
            ->join('hotels', 'tours.hotel_id', '=', 'hotels.id')
            ->where('contracts.id', $id)
            ->select(
                'contracts.*',
                'clients.full_name as client_name',
                'clients.phone as client_phone',
                'clients.email as client_email',
                'employees.full_name as employee_name',
                'countries.name as country',
                'cities.name as city',
                'hotels.name as hotel',
                'tours.start_date',
                'tours.end_date'
            )
            ->first();

        if (!$contract) {
            abort(404, 'Келісімшарт табылмады');
        }

        // Қызметтер тізімі
        $services = \DB::table('contract_service')
            ->join('services', 'contract_service.service_id', '=', 'services.id')
            ->where('contract_service.contract_id', $id)
            ->select(
                'services.name',
                'contract_service.price'
            )
            ->get();

        return view('reports.contract_report', compact('contract', 'services'));
    }

    public function customerHistory($id)
    {
        // Клиент дерегі
        $client = \App\Models\Client::find($id);

        if (!$client) {
            abort(404, 'Клиент табылмады');
        }

        // Клиенттің келісімшарттары
        $contracts = \DB::table('contracts')
            ->join('employees', 'contracts.employee_id', '=', 'employees.id')
            ->join('tours', 'contracts.tour_id', '=', 'tours.id')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->join('cities', 'tours.city_id', '=', 'cities.id')
            ->join('hotels', 'tours.hotel_id', '=', 'hotels.id')
            ->where('contracts.client_id', $id)
            ->select(
                'contracts.id',
                'contracts.total_price',
                'contracts.created_at',
                'employees.full_name as employee',
                'countries.name as country',
                'cities.name as city',
                'hotels.name as hotel',
                'tours.start_date',
                'tours.end_date'
            )
            ->get();

        // Келісімшарттар бойынша көрсетілген қызметтер
        $services = \DB::table('contract_service')
            ->join('services', 'contract_service.service_id', '=', 'services.id')
            ->whereIn('contract_service.contract_id', $contracts->pluck('id'))
            ->select(
                'contract_service.contract_id',
                'services.name',
                'contract_service.price'
            )
            ->get();

        return view('reports.customer_history', compact('client', 'contracts', 'services'));
    }

    public function popularServices()
    {
        $services = \DB::table('contract_service')
            ->join('services', 'contract_service.service_id', '=', 'services.id')
            ->select(
                'services.name',
                \DB::raw('COUNT(contract_service.id) as usage_count'),
                \DB::raw('SUM(contract_service.price) as total_income')
            )
            ->groupBy('services.name')
            ->orderByDesc('usage_count')
            ->get();

        return view('reports.popular_services', compact('services'));
    }

    public function employeesIncome(Request $request)
    {
        // Пайдаланушы таңдаған ай (YYYY-MM форматында)
        $selectedMonth = $request->input('month', now()->format('Y-m'));

        // Айды бөлу
        $year = substr($selectedMonth, 0, 4);
        $month = substr($selectedMonth, 5, 2);

        // Табыс есебі
        $incomes = \DB::table('employees')
            ->leftJoin('contracts', 'employees.id', '=', 'contracts.employee_id')
            ->leftJoin('contract_service', 'contracts.id', '=', 'contract_service.contract_id')
            ->select(
                'employees.full_name',
                \DB::raw('SUM(contract_service.price) as total_income')
            )
            ->whereYear('contracts.created_at', $year)
            ->whereMonth('contracts.created_at', $month)
            ->groupBy('employees.full_name')
            ->get();

        return view('reports.employee_income', compact('incomes', 'selectedMonth'));
    }


    public function index()
    {
        return view('reports.index');
    }

    public function customersByAddress(Request $request)
    {
        $address = $request->input('address');

        // Жол ауысулардан тазарту
        if ($address) {
            $address = str_replace(["\n", "\r"], ' ', $address);
            $address = trim($address);
        }

        $clients = collect();

        if ($address) {
            $clients = Client::where('address', 'LIKE', "%$address%")->get();
        }

        return view('reports.customers_by_address', compact('address', 'clients'));
    }




    /*--------------------------------------------------
    | 1. Ел бойынша турлар
    ---------------------------------------------------*/
    public function toursByCountry(Request $request)
    {
        $countryId = $request->input('country_id');

        // Барлық елдер — формада таңдау үшін
        $countries = \App\Models\Country::orderBy('name')->get();

        // Егер ел таңдалмаса — турлар бос
        $tours = collect();

        if ($countryId) {
            $tours = \DB::table('tours')
                ->join('countries', 'tours.country_id', '=', 'countries.id')
                ->join('cities', 'tours.city_id', '=', 'cities.id')
                ->join('hotels', 'tours.hotel_id', '=', 'hotels.id')
                ->select(
                    'tours.*',
                    'countries.name as country',
                    'cities.name as city',
                    'hotels.name as hotel'
                )
                ->where('tours.country_id', $countryId)
                ->get();
        }

        return view('reports.tours_by_country', compact('countries', 'tours', 'countryId'));
    }


    public function toursByCountryPdf()
    {
        $data = DB::table('tours')
            ->join('countries', 'tours.country_id', '=', 'countries.id')
            ->select('countries.name as country', DB::raw('COUNT(tours.id) as total'))
            ->groupBy('countries.name')
            ->orderByDesc('total')
            ->get();

        $pdf = PDF::loadView('reports.pdf.tours_by_country', compact('data'));
        return $pdf->download('tours_by_country.pdf');
    }

    /*--------------------------------------------------
    | 2. Баға диапазоны бойынша турлар
    ---------------------------------------------------*/
    public function toursByPrice(Request $request)
    {
        $min = $request->input('min_price');
        $max = $request->input('max_price');

        $tours = collect();

        // Егер екі баға да енгізілсе — турларды сүземіз
        if ($min !== null && $max !== null) {
            $tours = \DB::table('tours')
                ->join('countries', 'tours.country_id', '=', 'countries.id')
                ->join('cities', 'tours.city_id', '=', 'cities.id')
                ->join('hotels', 'tours.hotel_id', '=', 'hotels.id')
                ->select(
                    'tours.*',
                    'countries.name as country',
                    'cities.name as city',
                    'hotels.name as hotel'
                )
                ->whereBetween('tours.price', [$min, $max])
                ->get();
        }

        return view('reports.tours_by_price', compact('tours', 'min', 'max'));
    }


    public function toursByPricePdf(Request $request)
    {
        $from = $request->input('from', 100000);
        $to = $request->input('to', 500000);

        $tours = Tour::whereBetween('price', [$from, $to])->get();

        $pdf = PDF::loadView('reports.pdf.tours_by_price', compact('tours', 'from', 'to'));
        return $pdf->download('tours_by_price.pdf');
    }

    /*--------------------------------------------------
    | 3. Мекенжай бойынша клиенттер
    ---------------------------------------------------*/
    public function clientsByAddress(Request $request)
    {
        $address = $request->input('address');
        $clients = [];

        if ($address) {
            $clients = Client::where('address', 'like', "%{$address}%")->get();
        }

        return view('reports.clients_by_address', compact('clients', 'address'));
    }

    public function clientsByAddressPdf(Request $request)
    {
        $address = $request->input('address', '');
        $clients = Client::where('address', 'like', "%{$address}%")->get();

        $pdf = PDF::loadView('reports.pdf.clients_by_address', compact('clients', 'address'));
        return $pdf->download('clients_by_address.pdf');
    }

    /*--------------------------------------------------
    | 4. Қызметкерлердің кірісі
    ---------------------------------------------------*/
    public function employeeIncome()
    {
        $data = DB::table('contracts')
            ->join('employees', 'contracts.employee_id', '=', 'employees.id')
            ->select('employees.full_name', DB::raw('SUM(contracts.total_price) as total'))
            ->whereMonth('contracts.created_at', now()->month)
            ->groupBy('employees.full_name')
            ->orderByDesc('total')
            ->get();

        return view('reports.employee_income', compact('data'));
    }

    public function employeeIncomePdf()
    {
        $data = DB::table('contracts')
            ->join('employees', 'contracts.employee_id', '=', 'employees.id')
            ->select('employees.full_name', DB::raw('SUM(contracts.total_price) as total'))
            ->whereMonth('contracts.created_at', now()->month)
            ->groupBy('employees.full_name')
            ->orderByDesc('total')
            ->get();

        $pdf = PDF::loadView('reports.pdf.employee_income', compact('data'));
        return $pdf->download('employee_income.pdf');
    }

    /*--------------------------------------------------
    | 5. Танымал қызмет түрлері
    ---------------------------------------------------*/
    /*public function popularServices()
    {
        $data = DB::table('contract_services')
            ->join('services', 'contract_services.service_id', '=', 'services.id')
            ->select('services.name', DB::raw('COUNT(*) as total'))
            ->groupBy('services.name')
            ->orderByDesc('total')
            ->get();

        return view('reports.popular_services', compact('data'));
    }*/

    public function popularServicesPdf()
    {
        $data = DB::table('contract_services')
            ->join('services', 'contract_services.service_id', '=', 'services.id')
            ->select('services.name', DB::raw('COUNT(*) as total'))
            ->groupBy('services.name')
            ->orderByDesc('total')
            ->get();

        $pdf = PDF::loadView('reports.pdf.popular_services', compact('data'));
        return $pdf->download('popular_services.pdf');
    }

    /*--------------------------------------------------
    | 6. Клиент турларының тарихы
    ---------------------------------------------------*/
    public function clientHistory(Request $request)
    {
        $client_id = $request->input('client_id');
        $client = null;
        $contracts = [];

        if ($client_id) {
            $client = Client::find($client_id);
            $contracts = Contract::with('tour')->where('client_id', $client_id)->get();
        }

        return view('reports.client_history', compact('client', 'contracts'));
    }

    public function clientHistoryPdf(Request $request)
    {
        $client_id = $request->input('client_id');
        $client = Client::find($client_id);
        $contracts = Contract::with('tour')->where('client_id', $client_id)->get();

        $pdf = PDF::loadView('reports.pdf.client_history', compact('client', 'contracts'));
        return $pdf->download('client_history.pdf');
    }

    /*--------------------------------------------------
    | 7. Белгілі бір күндер аралығындағы турлар
    ---------------------------------------------------*/
    public function toursByDate(Request $request)
    {
        $from = $request->input('from', now()->subMonth());
        $to = $request->input('to', now());

        $tours = Tour::whereBetween('start_date', [$from, $to])->get();

        return view('reports.tours_by_date', compact('tours', 'from', 'to'));
    }

    public function toursByDatePdf(Request $request)
    {
        $from = $request->input('from', now()->subMonth());
        $to = $request->input('to', now());

        $tours = Tour::whereBetween('start_date', [$from, $to])->get();

        $pdf = PDF::loadView('reports.pdf.tours_by_date', compact('tours', 'from', 'to'));
        return $pdf->download('tours_by_date.pdf');
    }
}
