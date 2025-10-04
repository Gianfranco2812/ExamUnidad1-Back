<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Firestore;

class ClienteController extends Controller
{
    protected $firestore;

    public function __construct(Firestore $firestore)
    {
        $this->firestore = $firestore->database();
    }

    public function index()
    {
        $clientes = $this->firestore->collection('clientes')->documents();
        $data = [];

        foreach ($clientes as $cliente) {
            $data[] = array_merge(['id' => $cliente->id()], $cliente->data());
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $cliente = [
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
        ];

        $this->firestore->collection('clientes')->add($cliente);

        return response()->json(['message' => 'Cliente creado']);
    }

    public function update(Request $request, $id)
    {
        $this->firestore->collection('clientes')->document($id)->set([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
        ]);

        return response()->json(['message' => 'Cliente actualizado']);
    }

    public function destroy($id)
    {
        $this->firestore->collection('clientes')->document($id)->delete();

        return response()->json(['message' => 'Cliente eliminado']);
    }
}
