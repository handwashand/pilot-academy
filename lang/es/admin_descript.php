<?php

/*
 * Translating lesson videos with Descript. Keys mirror in every language (see
 * StudentSiteTranslationTest). See docs/descript-integration.md.
 */

return [
    'action' => [
        'button' => 'Traducir vídeo',
        'heading' => 'Traducir el vídeo con Descript',
        'description' => 'Descript traduce lo que se dice en el vídeo y crea la voz doblada y los subtítulos de cada idioma que marques. Cada idioma se traduce una sola vez y se guarda aquí, así que volver a pedirlo nunca gasta créditos dos veces. Solo se pueden enviar vídeos subidos, no enlaces de YouTube.',
        'video' => 'Vídeo',
        'languages' => 'Idiomas',
        'languages_help' => 'Los idiomas ya traducidos o en curso se muestran, pero no se pueden volver a enviar.',
        'kind' => 'Qué generar',
        'kind_dub' => 'Voz — el vídeo doblado en ese idioma',
        'kind_transcript' => 'Solo subtítulos y transcripción',
        'kind_help' => 'Una voz doblada consume más créditos de IA que los subtítulos. Cada resultado se genera una sola vez y se guarda aquí.',
        'confirmation' => 'Entiendo que esto envía el vídeo subido seleccionado a Descript y puede consumir minutos de contenido y créditos de IA.',
        'confirmation_required' => 'Confirma que quieres enviar este vídeo a Descript y consumir créditos.',
        'submit' => 'Iniciar traducción',
        'requested' => 'Traducción iniciada',
        'requested_body' => 'Descript está trabajando en: :languages. Sigue en segundo plano mientras se usa el panel, así que puedes salir de esta página. Un doblaje lleva unos minutos.',
        'nothing_new' => 'Nada nuevo que traducir',
        'nothing_new_body' => 'Todos los idiomas elegidos ya están traducidos o en curso.',
        'check' => 'Comprobar progreso',
        'checked' => 'Progreso comprobado',
        'checked_body' => ':done terminados, :running en curso, :failed con error.',
        'option' => ':language — :status',
    ],

    'status' => [
        'pending' => 'en espera',
        'translating' => 'traduciendo',
        'dubbing' => 'añadiendo la voz',
        'exporting' => 'guardando',
        'done' => 'listo',
        'failed' => 'error — márcalo para reintentar',
    ],

    'errors' => [
        'unreachable' => 'No se pudo contactar con Descript. Inténtalo de nuevo en unos minutos.',
        'out_of_credits' => 'El plan de Descript se ha quedado sin créditos de IA o minutos de medios.',
        'auth' => 'Descript rechazó el token de la API. Revisa DESCRIPT_API_TOKEN en el servidor.',
        'busy' => 'Descript está ocupado. Se volverá a intentar en la próxima comprobación.',
        'unavailable' => 'Descript tiene problemas ahora mismo. Se volverá a intentar en la próxima comprobación.',
        'rejected' => 'Descript rechazó la solicitud.',
        'translation_failed' => 'Descript no pudo traducir este vídeo.',
        'composition_not_found' => 'Descript terminó, pero no se pudo identificar su versión traducida.',
        'no_subtitles' => 'Descript terminó, pero los subtítulos traducidos llegaron vacíos.',
        'dub_failed' => 'Descript no pudo doblar este vídeo.',
        'file_missing' => 'El archivo de vídeo subido no está en el almacenamiento.',
        'import_failed' => 'Descript no pudo importar este vídeo.',
    ],
    'course' => [
        'button' => 'Traducir los vídeos de las lecciones',
        'heading' => 'Traducir todos los vídeos de lecciones de este curso',
        'description' => 'Se enviarán a Descript :videos vídeos subidos de :lessons lecciones, para los idiomas marcados. Un vídeo o idioma ya traducido o en curso se omite y no cuesta nada. Usa minutos de contenido y créditos de IA de Descript.',
        'submit' => 'Poner en cola',
        'queued' => 'Traducciones en cola',
        'queued_body' => ':count traducciones en cola. Pulsa Comprobar progreso para iniciarlas — cada una tarda unos minutos.',
    ],

    'cancel' => [
        'button' => 'Cancelar traducciones',
        'heading' => 'Cancelar las traducciones en curso',
        'description' => 'Marca los idiomas que quieres detener. Un paso que Descript ya empezó no se retira, pero no se inicia ninguno de los siguientes. Un idioma cancelado aparece con error y puedes volver a traducirlo más tarde con Traducir vídeo.',
        'submit' => 'Cancelarlas',
        'option' => ':language — :count en curso',
        'done' => 'Traducciones canceladas',
        'done_body' => ':count traducción cancelada.|:count traducciones canceladas.',
        'cancelled_by' => 'Cancelada por :name.',
    ],

    'remake' => [
        'button' => 'Rehacer',
        'heading' => 'Rehacer una traducción terminada',
        'description' => 'Para un doblaje terminado que hay que rehacer, por ejemplo tras corregir la redacción. Se elimina la versión terminada, los alumnos ven el vídeo original hasta que la nueva esté lista y se vuelve a pagar a Descript por cada idioma que marques.',
        'submit' => 'Rehacer',
        'done' => 'Rehaciéndola',
    ],
];
