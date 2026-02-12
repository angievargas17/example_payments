<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Values\PaymentsMethodValues;
use Illuminate\Http\Response;
use App\Events\Notifications;

class PaymentsController extends Controller
{

    public function __construct()
    {
       
    }

    public function payments(Request $request)
    {
        try {
            $method = $request->method;

            $PaystrategyClass = PaymentsMethodValues::METHODS[$method] ?? throw new \Exception("El metodo de pago no es valido");
            $strategy = new $PaystrategyClass();
            $response = $strategy->getMethod($request->amount);

            // Se dispara el evento de notificación
            // con la informacion del pago
            event(new Notifications(
                $method,
                $request->amount,
                $response['transactionId']
            ));

            return response()->json([
                'status' => 'Pago procesado exitosamente',
                'message' => $response
            ], Response::HTTP_OK);


        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'Ocurrio un error al procesar el pago',
                'message' => $th->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
