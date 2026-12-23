@extends('errors.layout')
@section('code', '403')
@section('title', 'Acceso denegado')
@section('message', $exception->getMessage() ?: 'No tienes permisos suficientes para realizar esta acción o ver este recurso.')
