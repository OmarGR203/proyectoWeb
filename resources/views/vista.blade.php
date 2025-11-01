<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>{{-- $nombreSistema --}}</h3>
    <p>El id recibido es <h4>{{-- $id --}}</h4></p>
    <p>Estas en el archivo vista</p>
    <p>Este es mi primer encuentro con laravel</p>


    <a href="{{ route('vista.create') }}">Crear</a>
    <br>
    <a href="{{ route('vista.edit') }}">Editar</a>
    <br>
    <a href="{{ route('vista.show') }}">Mostrar</a>
    <br>
    <a href="{{ route('vista.destroy') }}">Eliminar</a>
    

    <ul class="list-disc list-inside text-left mx-auto w-48 bg-white p-4 rounded-lg shadow">
        @for ($i = 1; $i <= 10; $i++)
            <li>Número {{ $i }}</li>
        @endfor
    </ul>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Correo</th>
                <th>Nivel</th>
            </tr>
        </thead>
        <tbody>
          @for ($i = 1; $i <= 5; $i++)
            <tr>
                <td>{{ $i }}</td>
                <td>Usuario {{ $i }}</td>
                <td>{{$edad = 17 + $i }}</td>
                <td>usuario{{ $i }}@correo.com</td>
                <td>
                    @if($edad < 19)
                        <span>Joven</span>
                    @elseif($edad >= 19 && $edad <= 21)
                       <span>Adulto</span> 
                    @else
                        <span>Mayor</span>
                    @endif
                </td>
            </tr>
           @endfor 
        </tbody>

    </table>

</body>
</html>