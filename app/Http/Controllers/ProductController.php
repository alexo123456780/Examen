<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\shared\InternalException;

class ProductController extends Controller
{

    public function all(): JsonResponse{

        try{

            $products = Producto::all();

            $products_active = [];

            foreach($products as $product){

                if($product['bactivo'] === true){

                    $products_active[] = $product;
                }
            }

            if(empty($products_active)){

                return response()->json([
                    'status' => true,
                    'message' => 'No hay productos disponibles',
                    'data' => [],
                    'code' => 200
                ],200);
            }

            $products_all = collect($products_active)->map(function($product){

                if($product && $product['txtfoto']){

                    $product['txtfoto'] = asset('storage/'.$product['txtfoto']);
                }
                return $product;
            });

            return response()->json([

                'status' => true,
                'message' => 'Lista de productos disponibles',
                'data' => $products_all,
                'code' => 200
            ],200);

        }catch(\Exception $e){

            return InternalException::exceptionJson($e);
        }
    }


    //Encontrar por el id del producto
    public function findById($iid): JsonResponse{

        try{

            $product = Producto::with('categoria')->find($iid);

            if(!$product){

                return response()->json([

                    'status' => false,
                    'message' => 'No se hayo informacion del producto con el id '.$iid,
                    'code' => 404
                ],404);
            }

           $product->txtfoto ? asset('storage/'.$product->txtfoto) : null;
           $product->categoria->txtfoto ? asset('storage/'.$product->categoria->txtfoto) : null;

           return response()->json([

            'status' => true,
            'message' => 'Informacion del producto',
            'data' => $product,
            'code' => 200
           ],200);

        }catch(\Exception $e){
            return InternalException::exceptionJson($e);
        }
    }


    //crear un producto
    public function create(NewProductRequest $request){

        try{

            $body = $request->validated();

            if($request->hasFile('txtfoto')){

                $file = $request->file('txtfoto');

                $route_save = time(). '.'.$file->getClientOriginalExtension();

                $file->storeAs('perfiles', $route_save, 'public');

                $body['txtfoto'] = 'perfiles/'.$route_save;
            }

            $new_product = Producto::create($body);

            return response()->json([

                'status' => true,
                'message' => 'Producto creado exitosamente',
                'data' => $new_product,
                'code' => 201
            ],201);

        }catch(\Exception $e){

            return InternalException::exceptionJson($e);

        }
    }



    //editar el producto
    public function update(UpdateProductRequest $request, $iid){

        try{

            $body = $request->validated();

            $product = Producto::find($iid);

            if(!$product){

                return response()->json([

                    'status' => false,
                    'message' => 'No se encontro informacion del producto con id '.$iid,
                    'code' => 404
                ],404);
            }

            if($request->hasFile('txtfoto')){

                $file = $request->file('txtfoto');

                $route_save = time(). '.'.$file->getClientOriginalExtension();

                $file->storeAs('perfil_actualizado', $route_save, 'public');

                $body['txtfoto'] = 'perfi_actualizado/'.$route_save;
            }

            $product->update([
                'txtnombre' => $body['txtnombre']?? $product['txtnombre'],
                'txtfoto' => $body['txtfoto']??null,
                'dprecio' => $body['dprecio'] ?? $product['dprecio'],
                'istock' => $body['istock']?? $product['istock'],
                'iidcategoria' => $body['iidcategoria'] ?? $product['iidcategoria'],
            ]);

            return response()->json([

                'status' => true,
                'message' => 'Producto actualizado correctamente',
                'data' => $product,
                'code' => 200
            ],200);
            
        }catch(\Exception $e){

            return InternalException::exceptionJson($e);
        }
    }

    //eliminar producto logicamente osea solo cambiar el estado de activo a false
    public function delete($iid){

        try{

            $product = Producto::find($iid);

            if(!$product){

                return response()->json([

                    'status' => false,
                    'message' => 'No se encontro informacion del producto con id '.$iid,
                    'code' => 404,

                ],404);
            }

            if(!$product->bactivo){

                return response()->json([

                    'status' => false,
                    'message' => 'El producto ya fue eliminado',
                    'code' => 400
                ],400);
            }

            $product->update(['bactivo' => false ]);

            return response()->json([

                'status' => true,
                'message' => 'Producto eliminado correctamente',
                'data' => $product,
                'code' => 200
            ],200);

        }catch(\Exception $e){

            return InternalException::exceptionJson($e);
        }






    }



















    
}
