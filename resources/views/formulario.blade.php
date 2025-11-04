@extends('Layaut.component')
@section('content')

<div class="formulario">
    <!-- Template Main CSS File -->
    <style type="text/css">
        .contact {
            margin-top: 40px;
        }

        .btn-enviar {
            font-family: "Poppins", sans-serif;
            font-weight: 500;
            font-size: 16px;
            letter-spacing: 1px;
            display: inline-block;
            padding: 10px 28px;
            border-radius: 5px;
            transition: 0.5s;
            margin-top: 10px;
            color: #fff;
            background: #f28d1d;
            border: 2px solid #f28d1d;
        }

        .btn-enviar:hover {
            background: transparent;
            color: #f28d1d;
        }

        .contact .btn-consultar {
            font-family: "Poppins", sans-serif;
            font-weight: 500;
            font-size: 15px;
            letter-spacing: 1px;
            display: inline-block;
            padding: 5px 15px;
            border-radius: 5px;
            transition: 0.5s;
            color: #fff;
            background: #f28d1d;
            border: 2px solid #f28d1d;
            overflow: hidden;
            text-align: center;
            box-sizing: border-box;
        }

        .contact .btn-consultar:hover {
            background: transparent;
            color: #f28d1d;
        }

        .section-title h1 {
            font-family: "Poppins";
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding-bottom: 20px;
            position: relative;
        }

        nav {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            overflow: hidden;
            background-color: rgba(44, 79, 158, 1);
            width: 100%;
            padding: 15px;
        }

        nav img {
            max-height: 40px;
        }

    </style>
    <nav class="col-12">
        <div><img src="{{asset('img/logo.png')}}"></div>
        <div>
            <a href="{{route('inicio')}}" class="btn-enviar">Volver</a>
        </div>
    </nav>
  
    <div class="m-5">
        <div class="container">
            <div class="row">
                <div class="section-title col-lg-8 offset-lg-2">
                    <h1>Por favor ingresar la siguiente información:</h1>
                </div>
                <div class="col-lg-8 offset-lg-2 mt-5 mt-lg-0">
                    <form method="POST" action="{{ route('registroPost') }}" role="form">
                        @csrf
                        <div class="form-group">
                            <input required type="number" class="form-control" name="numeroPredial" id="numeroPredial" placeholder="Número predial"/>
                             {{$errors->first('numeroPredial')}}
                            <div class="validate"></div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-9 form-group">
                                <input required type="number" class="form-control" name="area" id="area"
                                    placeholder="Área M²" da/>
                                     {{$errors->first('area')}}
                                <div class="validate"></div>
                            </div>
                            <div class="col-md-3 form-group">
                                <a href="https://oficinavirtualcucuta.co/Predial/Index"
                                    target="_blank" type="button" class="form-control btn-consultar">Consultar</a>
                                <div class="validate"></div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 form-group">
                                <input required type="text" name="direccion" class="form-control" id="direccion"
                                    placeholder="Dirección"/>
                                <div class="validate"></div>
                            </div>
                            <div class="col-md-6 form-group">
                                <select name="barrio" id="barrio" class="form-control">
                                    <option hidden selected>Barrio</option>
                                    <option>Chapinero</option>
                                    <option>Comuneros</option>
                                    <option>Motilones</option>
                                    <option>Buenos Aires</option>
                                    <option>La Hermita</option>
                                    <option>Camilo Daza</option>
                                    <option>Aeropuerto</option>
                                    <option>Virgilio Barco</option>
                                    <option>San Gerardo</option>
                                    <option>Cerrito</option>
                                    <option>Toledo Plata</option>
                                    <option>Porvenir</option>
                                    <option>Cumbres del Norte</option>
                                    <option>Alonsito</option>
                                    <option>Simon Bolivar</option>
                                    <option>Otros</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <input required type="text" class="form-control" name="name" id="name"
                                placeholder="Nombre solicitante" />
                                 {{$errors->first('name')}}
                            <div class="validate"></div>
                        </div>
                        <div class="form-group">
                            <input required type="text" class="form-control" name="cedula" id="cedula"
                                placeholder="Número de cédula" />
                                 {{$errors->first('cedula')}}
                            <div class="validate"></div>
                        </div>
                        <div class="form-group">
                            <input required type="text" class="form-control" name="telefono" id="telefono"
                                placeholder="Teléfono" />
                                 {{$errors->first('telefono')}}
                            <div class="validate"></div>
                        </div>
                        <div class="form-group">
                            <input required type="text" class="form-control" name="email" id="email"
                                placeholder="Correo electrónico" />
                                 {{$errors->first('email')}}
                            <div class="validate"></div>
                        </div>
                        <!--
              <div class="mb-3">
                <div class="loading">Cargando</div>
                <div class="error-message"></div>
                <div class="sent-message">Sus datos han sido cargados</div>
              </div>
              -->
                        <div class="form-group">
                            <div class="text-center"><button type="submit" class="btn-enviar">Enviar solicitud</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
    <div id="preloader"></div>
 @if (session()->has('status'))
    <div class="overlay active" id="overlay">
        <div class="popup active" id="popup">
           <a href="{{route('inicio')}}" id="btn-cerrar-popup" class="btn-cerrar-popup"><i class="fas fa-times"></i></a>
            <img src="img/success.png"  alt="logo">
            <h3>Su solicitud ha sido enviada con Éxito!</h3>
            <h4 style="font-size: larger;">Para ingresar verifique su correo electrónico, donde se enviaran los pasos a seguir, no olvide revisar la bandeja spam
            </h4>
            <div class="form-group">
                <div class="text-center"><a href="http://cliente.kyvosllc.com.co/#/login"><button  class="btn-enviar">Entrar al sistema</button></a>
            </div>
         </div>
        </div>

    </div>
    @endif
    <script type="text/javascript">
        var btnAbrirPopup = document.getElementById('btn-abrir-popup'),
            overlay = document.getElementById('overlay'),
            popup = document.getElementById('popup'),
            btnCerrarPopup = document.getElementById('btn-cerrar-popup');

        btnAbrirPopup.addEventListener('click', function(){
            overlay.classList.add('active');
            popup.classList.add('active');
        });

        btnCerrarPopup.addEventListener('click', function(e){
            e.preventDefault();
            overlay.classList.remove('active');
            popup.classList.remove('active');
        });

    </script>
</div>
@endsection
