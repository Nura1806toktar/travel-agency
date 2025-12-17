<?php



namespace App\Http\Controllers;

use App\Models\{Contract, Client, Employee, Tour, Service, ContractService};
use Illuminate\Http\Request;
use PDF; // dompdf пакеті арқылы (төменде орнату тәсілі бар)

class ContractController extends Controller
{
    public function index()
    {
        $contracts = \App\Models\Contract::with(['client', 'tour'])->get();
        return view('contracts.index', compact('contracts'));
    }


    public function create()
    {
        $clients = Client::all();
        $employees = Employee::all();
        $tours = Tour::all();
        $services = Service::all();

        return view('contracts.create', compact('clients', 'employees', 'tours', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'employee_id' => 'required',
            'tour_id' => 'required',
        ]);

        $tour = Tour::findOrFail($request->tour_id);
        $total = $tour->price;

        $contract = Contract::create([
            'client_id' => $request->client_id,
            'employee_id' => $request->employee_id,
            'tour_id' => $request->tour_id,
            'total_price' => $total,
        ]);

        // Қосымша қызметтер болса, қосамыз
        if ($request->has('services')) {
            foreach ($request->services as $serviceId) {
                $service = Service::find($serviceId);
                ContractService::create([
                    'contract_id' => $contract->id,
                    'service_id' => $serviceId,
                    'price' => $service->price
                ]);
                $total += $service->price;
            }
            $contract->update(['total_price' => $total]);
        }

        return redirect()->route('contracts.index')->with('success', 'Келісімшарт сәтті құрылды!');
    }

    public function show(Contract $contract)
    {
        $contract->load(['client', 'employee', 'tour', 'services']);
        return view('contracts.show', compact('contract'));
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'Келісімшарт жойылды!');
    }

    // PDF генерациясы
    public function pdf(Contract $contract)
    {
        $contract->load(['client', 'employee', 'tour', 'services']);
        $pdf = PDF::loadView('contracts.pdf', compact('contract'));
        return $pdf->download('contract_'.$contract->id.'.pdf');
    }
}
