@extends('layouts.master')
@section('content')
    <div class="container">
        <div class="blanc">
            <h1>Liste de mes Employes</h1>
        </div>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID de l'équipe</th>
                <th>Code équipe</th>
                <th>Designation d'équipe</th>
                <th>Modification</th>

            </tr>
            </thead>
            @foreach($mesEquipes as $unEmp)
                <tr>
                    <td>{{$unEmp->ID}}</td>
                    <td>{{$unEmp->CodeEq}}</td>
                    <td>{{$unEmp->DesiEq}}</td>
                    <td style="text-align: center;">
                        <a href="{{url('/modifierEquipe')}}/{{$unEmp->ID}}">
                        <span class="glyphicon glyphicon-pencil" data-toggle="tooltip" data-placement="top" title="Modifier">

                        </span></a>
                    </td>
                </tr>
            @endforeach
            <br><br>
        </table>
    </div>
