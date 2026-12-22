<?php

interface MensajeExitoEncuesta {
  public function obtenerMensaje($encuesta);
}

class MensajeExitoDefault implements MensajeExitoEncuesta {
  public function obtenerMensaje($encuesta) {
    return $encuesta["mensaje_exito"] ?? "La informaci&oacute;n se ha enviado exitosamente.";
  }
}

class MensajeExitoEncuesta48 implements MensajeExitoEncuesta {
  public function obtenerMensaje($encuesta) {
    return "Se recibió su gestión, la misma será resuelta en los próximos 10 días hábiles, 
    en caso de exceder dicho plazo le será comunicado por parte de la Oficina de la Contraloría de Servicios,
    al correo que usted tiene registrado en nuestro sistema.";
  }
}

class MensajeExitoEnero2027 implements MensajeExitoEncuesta {
  public function obtenerMensaje($encuesta){
    return "La información se ha enviado exitosamente, estaremos gestionando su solicitud a partir del 4 de enero de 2027.";
  }
}

class MensajeExitoEncuestaFactory {
  public static function crear($encuesta_id) {
    switch ((int)$encuesta_id) {
      case 48:
        return new MensajeExitoEncuesta48();
      case 76: // Marchamo en desarrollo (67 en producción)
      case 30: // Pre-solicitud de crédito
      case 20: // Vivienda
      case 9:  // Vehículo
      case 24: // Tarjetas de débito
      case 22: // Tarjeta de crédito
      case 37: // Solicitudes de ahorro
      case 32: // Caja de Ande Asistencia
      case 13: // Redención de puntos
      case 33: // Desarrollo económico
      case 25: // Seguro viajero
        return new MensajeExitoEnero2027();
      default:
        return new MensajeExitoDefault();
    }
  }
}

?>
