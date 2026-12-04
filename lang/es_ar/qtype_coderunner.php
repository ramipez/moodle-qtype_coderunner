<?php
// This file is part of CodeRunner - http://coderunner.org.nz/
//
// CodeRunner is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// CodeRunner is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with CodeRunner.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'qtype_coderunner', language 'es_ar' (Español Argentina)
 *
 * @package   qtype_coderunner
 * @copyright Richard Lobb 2012-2023
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aborted'] = 'La evaluación fue interrumpida por un error.';
$string['ace_aria_label'] = 'Editor de código - Ingresá tu código acá.';
$string['ace_gapfillerui_line_height_descr'] = 'El interlineado, en píxeles, utilizado por el editor; también determina la altura del cuadro de respuesta junto con la configuración de "filas". El valor por defecto es el que usa normalmente el editor Ace, pero puede usarse un valor mayor, como 22, para una apariencia menos comprimida.';
$string['ace_gapfillerui_ui_source_descr'] = '"globalextra" para tomar el código a mostrar del campo globalextra, o "test0" para tomarlo del campo testcode del primer caso de prueba.';
$string['ace_ui_notready'] = 'El editor Ace no está listo. ¿Intentás recargar la página?';
$string['aceui_auto_switch_light_dark_descr'] = 'Permite que una preferencia del navegador o del sistema operativo por temas oscuros reemplace un tema claro predefinido en Ace.';
$string['aceui_live_autocompletion_descr'] = 'Habilitar el modo de autocompletado en vivo del editor Ace.';
$string['aceui_font_size_descr'] = 'Tamaño de fuente del editor Ace.';
$string['aceui_import_from_scratchpad_descr'] = 'Si es verdadero, permite que el editor Ace reciba la respuesta en formato JSON usada por la interfaz Scratchpad y extraiga el código de respuesta. Facilita el cambio de interfaces. Dejalo en verdadero a menos que quieras que Ace edite objetos JSON con una clave "answer_code".';
$string['aceui_theme_descr'] = 'Tema del editor Ace. Por defecto es el tema claro "textmate". Un tema oscuro alternativo es "tomorrow_night". El tema claro puede ser reemplazado por preferencias del usuario; ver auto_switch_dark.';
$string['addingcoderunner'] = 'Agregando una nueva Pregunta CodeRunner';
$string['ajax_error'] = '*** ERROR AJAX. ¡NO GUARDES ESTO! ***';
$string['allok'] = '¡Pasó todas las pruebas! ';
$string['allornone'] = 'El código de prueba debe proporcionarse para todos los casos de prueba o para ninguno.';
$string['allornothing'] = 'Calificación todo o nada';
$string['allornothing_help'] = 'Si se marca "Todo o nada", todos los casos de prueba deben ser satisfechos para que el envío obtenga alguna calificación. De lo contrario, la calificación se obtiene sumando las calificaciones de todos los casos de prueba que pasan y expresándola como fracción de la calificación máxima posible.

Las calificaciones por caso de prueba sólo pueden especificarse si la casilla todo-o-nada está desmarcada.

Si se usa un calificador de plantilla que otorga calificaciones parciales a los casos de prueba, "Todo o nada" generalmente debería estar desmarcado.';
$string['allowattachments'] = 'Permitir adjuntos';
$string['allowattachments_help'] = 'Si se permite a los estudiantes agregar adjuntos a sus envíos y, en tal caso, cuántos. Los adjuntos se copian al directorio de trabajo en tiempo de ejecución y se proporciona a la plantilla una lista separada por comas con los nombres de los adjuntos en la variable Twig {{ ATTACHMENTS }}. Advertencia: permitir adjuntos puede tener implicaciones de rendimiento o espacio en disco para los servidores Moodle y Jobe con clases grandes y/o adjuntos grandes.';
$string['allowedfilenames'] = 'Nombres de archivo permitidos';
$string['allowedfilenamesregex'] = 'Nombres de archivo permitidos (expresión regular)';
$string['allowedfilenames_help'] = 'Todos los nombres de archivo subidos deben coincidir con la expresión regular PHP (Perl) dada, si no está vacía. Por ejemplo, usá \'.+\\\\.cpp\' para permitir cualquier archivo C++ o \'(?!Prog)\\\\.java\' para permitir cualquier archivo Java excepto \'Prog.java\'. Además, los nombres de archivo deben contener solo caracteres alfanuméricos más guion bajo, guion y punto, no deben comenzar con doble guion bajo (\'\_\_\') y no deben entrar en conflicto con ningún nombre de archivo de soporte. La Descripción es un mensaje de texto que se muestra al estudiante para explicar qué archivo(s) se esperan. Dejalo vacío para mostrar la propia expresión regular. Dejá ambos vacíos para omitir la verificación de expresión regular.';
$string['allowmultiplestdins'] = 'Permitir múltiples entradas estándar';
$string['answer'] = 'Respuesta de muestra';
$string['answerprompt'] = 'Respuesta:';
$string['answer_help'] = 'Acá puede ingresarse una respuesta de muestra para verificación por parte del autor de la pregunta y, opcionalmente, mostrarse a los estudiantes durante la revisión. También es utilizada por el script de evaluación masiva. La corrección de una respuesta no vacía se verifica al guardar, a menos que "Validar al guardar" esté desmarcado.';
$string['answerunchanged'] = 'Debés completar o editar la respuesta precargada.';
$string['answerrequired'] = 'Por favor proporcioná una respuesta no vacía';
$string['answertooshort'] = 'Respuesta demasiado corta. Debe tener al menos {$a} caracteres.';
$string['atleastonetest'] = 'Debés proporcionar al menos un caso de prueba para esta pregunta.';
$string['ace-language'] = 'Lenguaje Ace';
$string['advanced_customisation'] = 'Personalización avanzada';
$string['answerbox_group'] = 'Cuadro de respuesta';
$string['answerboxlines'] = 'Filas';
$string['answerbox_group_help'] = 'Establecé el número de filas para asignar al cuadro de respuesta. Esto determina la altura mínima del elemento de interfaz de usuario (por ejemplo, Ace) que controla el cuadro de respuesta. El ancho se ajusta a la ventana. Si la respuesta desborda el cuadro vertical u horizontalmente, aparecerán barras de desplazamiento.';
$string['answerpreload'] = 'Contenido previo del cuadro de respuesta';
$string['answerpreload_help'] = 'El texto proporcionado aquí se precargará en el cuadro de respuesta del estudiante.';
$string['asolutionis'] = 'Mostrar/ocultar solución del autor de la pregunta:';
$string['attachmentoptions'] = 'Opciones de adjuntos';
$string['attachmentsoptional'] = 'Los adjuntos son opcionales';
$string['attachmentsrequired'] = 'Requerir adjuntos';
$string['attachmentsrequired_help'] = 'Esta opción especifica el número mínimo de adjuntos requeridos para que una respuesta sea calificada.';

$string['autotagbycategorytitle'] = 'Etiquetado automático de CodeRunner por categoría';
$string['autotagbycategoryindextitle'] = 'Etiquetador automático de preguntas CodeRunner';

$string['badacelangstring'] = 'Cadena de lenguaje Ace inválida';
$string['badcputime'] = 'El límite de tiempo de CPU debe dejarse en blanco o debe ser un entero mayor que cero';
$string['bad_dotdotdot'] = 'Uso incorrecto de \'...\'. Debe estar al final, después de dos penalidades numéricas crecientes';
$string['bademptyprecheck'] = 'La preverificación falló con la siguiente salida inesperada.';
$string['bad_empty_splitter'] = 'El separador de pruebas no puede estar vacío cuando se usa una plantilla combinadora';
$string['badfilenamesregex'] = 'Expresión regular inválida';
$string['badfiles'] = 'Nombre(s) de archivo no permitido(s): {$a}';
$string['badjsonfunc'] = 'Función JSON incorporada desconocida ({$a->func})';
$string['badjson'] = 'Salida JSON incorrecta del calificador combinador. La salida fue: {$a->output}';
$string['badmemlimit'] = 'El límite de memoria debe dejarse en blanco o debe ser un entero no negativo';
$string['bad_new_prototype_name'] = 'Nombre inválido para nuevo prototipo: ya está en uso';
$string['badpenalties'] = 'El régimen de penalidades debe ser una lista separada por comas de números en el rango [0, 100]';
$string['badquestion'] = 'Error en la pregunta';
$string['badrandomintarg'] = 'Argumento incorrecto para la función JSON @randomint';
$string['badrandompickarg'] = 'Argumento incorrecto para la función JSON @randompick';
$string['badresultstable'] = 'Tabla de resultados de prueba incorrecta. Debe ser una lista de listas.';
$string['badsandboxparams'] = 'El campo "Otros" (parámetros de sandbox) debe estar en blanco o ser un registro JSON válido';
$string['badtemplateparams'] = 'Los parámetros de plantilla deben evaluarse en blanco o en un registro JSON válido. Se obtuvo: <pre class="templateparamserror">{$a}</pre>';
$string['baduiparams'] = 'Los parámetros de UI deben estar en blanco o ser un registro JSON válido.';
$string['brokencombinator'] = 'Se esperaban {$a->numtests} resultados de prueba, se obtuvieron {$a->numresults}. ¿Quizás salida excesiva o error en la pregunta?';
$string['brokentemplategrader'] = 'Salida incorrecta del calificador: {$a->output}. La ejecución del programa puede haberse abortado (por ejemplo, tiempo límite o memoria excedida).';
$string['browsequestions'] = 'Explorar preguntas';
$string['bulkquestiontester'] = 'El <a href="{$a->link}">script de evaluación masiva</a> verifica que las respuestas de muestra de todas las preguntas en el contexto actual estén marcadas correctamente. Útil sólo una vez que se hayan agregado algunas preguntas con respuestas de muestra; la instalación inicial no tiene ninguna.';
$string['bulktestallincontext'] = 'Evaluar todo';
$string['bulktestcontinuefromhere'] = 'Ejecutar nuevamente o retomar desde aquí';
$string['bulktestindextitle'] = 'Evaluación masiva de CodeRunner';
$string['bulktestrun'] = 'Ejecutar todas las pruebas de preguntas para todas las preguntas del sistema (lento, solo administradores)';
$string['bulktesttitle'] = 'Evaluando preguntas en {$a}';
$string['bulktestalltitle'] = 'Evaluando TODAS las preguntas del sitio.';

$string['cannotrunprototype'] = 'Este es un prototipo y no puede ejecutarse. Si deseás usar este prototipo, creá una nueva pregunta y establecé este tipo de pregunta.';
$string['coderunnercategories'] = 'Categorías con preguntas CodeRunner';
$string['coderunnercontexts'] = 'Contextos con preguntas CodeRunner';
$string['coderunner'] = 'Código de Programa';

$string['coderunner_install_testsuite_title'] = 'Suite de prueba para las respuestas de muestra de CodeRunner';
$string['coderunner_install_testsuite_title_desc'] = 'El <a href="{$a->link}">script de prueba de respuestas de muestra</a> verifica que las preguntas con respuestas de muestra funcionen correctamente.';
$string['coderunner_install_testsuite_intro'] = 'Esta página te permite probar que las preguntas de CodeRunner con respuestas de muestra funcionen correctamente.';
$string['coderunner_install_testsuite_failures'] = 'Pruebas que fallaron';
$string['coderunner_install_testsuite_noanswer'] = 'Preguntas sin respuestas de muestra';

$string['coderunner:sandboxwsaccess'] = 'Permitir acceso al sandbox Jobe a través de servicios web';
$string['coderunner:viewhiddentestcases'] = 'Ver casos de prueba ocultos al revisar preguntas';
$string['coderunner_help'] = 'En respuesta a una pregunta, que es una especificación para un fragmento de programa, función o programa completo, el respondedor ingresa código fuente en un lenguaje de computadora especificado que satisface la especificación.';
$string['coderunner_link'] = 'question/type/coderunner';
$string['coderunner_question_type'] = 'Tipo de pregunta CodeRunner: ';
$string['coderunnersettings'] = 'Configuración de CodeRunner';
$string['coderunnersummary'] = 'La respuesta es código de programa que se ejecuta en el contexto de un conjunto de casos de prueba para determinar su corrección.';
$string['coderunnertype'] = 'Tipo de pregunta';
$string['coderunnertype_help'] = 'Seleccioná el lenguaje de programación y el tipo de pregunta. Una vez seleccionado un tipo, los detalles pueden verse en el panel "Detalles del tipo de pregunta" que aparece a continuación.';
$string['coderunnerwssettings'] = 'Configuración del servicio web del sandbox';
$string['columncontrols'] = 'Tabla de resultados';
$string['columncontrols_help'] = 'Las casillas de verificación seleccionan qué columnas de la tabla de resultados se mostrarán al estudiante después del envío';

$string['confirm_proceed'] = 'Si guardás esta pregunta con "Personalizar" desmarcado, se perderán todas las personalizaciones realizadas. ¿Continuar?';
$string['confirmreset'] = '¿Descartar todo tu trabajo en esta pregunta y restablecer el cuadro de respuesta al valor precargado original?';
$string['corruptuiparams'] = 'Los parámetros de UI de esta pregunta o su prototipo están dañados. Procedé con precaución.';
$string['cputime'] = 'Límite de tiempo (seg)';
$string['customisationcontrols'] = 'Personalización';
$string['customise'] = 'Personalizar';
$string['customisation'] = 'Personalización';

$string['datafiles'] = 'Archivos de soporte';
$string['datafiles_help'] = 'Los archivos subidos aquí se agregarán al directorio de trabajo cuando se ejecute el programa de plantilla expandida. Esto permite agregar cómodamente archivos de datos grandes o de soporte.';
$string['default_penalty_regime'] = 'Régimen de penalidades predeterminado';
$string['default_penalty_regime_desc'] = 'El régimen de penalidades predeterminado para aplicar a nuevas preguntas, que consiste en una lista separada por comas de porcentajes de penalidad, opcionalmente terminando en ", ..." para significar una progresión aritmética continua.';

$string['display'] = 'Visualización';
$string['downloadquizattempts'] = 'Descargar intentos del cuestionario';
$string['downloadquizattemptshelp'] = 'Hacé clic en el curso correspondiente y/o en el botón de descarga
        para el curso y cuestionario que deseás descargar. Los números entre paréntesis
        después de los cursos son la cantidad de cuestionarios en el curso con al menos
        un envío. Los números entre paréntesis después del nombre del cuestionario
        son la cantidad de envíos.';
$string['duplicateprototype'] = 'Esta pregunta fue definida de tipo \'{$a->crtype}\' pero el prototipo no es único en las siguientes preguntas: {$a->outputstring} Por favor eliminá todas las instancias excepto una, o seleccioná otro tipo de pregunta.';
$string['editingcoderunner'] = 'Editando una Pregunta CodeRunner';
$string['empty_new_prototype_name'] = 'El nombre del nuevo tipo de pregunta no puede estar vacío';
$string['emptypenaltyregime'] = 'El régimen de penalidades debe estar definido (desde la versión 3.1)';
$string['emptysandboxlanguage'] = 'El lenguaje del sandbox no puede estar vacío al crear un prototipo.';
$string['enable'] = 'Habilitar';
$string['enablecombinator'] = 'Habilitar combinador';
$string['enable_diff_check'] = 'Habilitar botón "Mostrar diferencias"';
$string['enable_diff_check_desc'] = 'Presentar a los estudiantes un botón "Mostrar diferencias" si su respuesta es incorrecta y se usa un validador de coincidencia exacta';
$string['enable_sandbox_desc'] = 'Permitir el uso del sandbox especificado para ejecutar envíos de estudiantes';
$string['enter_to_submit'] = 'Presioná Enter para enviar...';
$string['equalitygrader'] = 'Coincidencia exacta';
$string['error_loading_prototype'] = 'Error al cargar el prototipo. ¿Quizás problemas de red o servidor caído?';
$string['error_loading_ui_descr'] = 'Error al cargar la descripción de la interfaz. ¿Quizás problemas de red o servidor caído?';
$string['erroroninit'] = '**** ERROR AL INICIALIZAR LA PREGUNTA ****<br>{$a->error}<br>';
$string['errorstring-ok'] = 'OK';
$string['errorstring-autherror'] = 'No autorizado para usar el sandbox';
$string['errorstring-blocked-url'] = 'La URL está bloqueada. Verificá la URL de Jobe y la configuración de seguridad HTTP de Moodle.';
$string['errorstring-duplicate-name'] = 'Renombrá la clase; este nombre entra en conflicto con archivos de soporte de esta pregunta.';
$string['errorstring-jobe400'] = 'Error del servidor sandbox Jobe: ';
$string['errorstring-jobe-failed'] = 'Falló la solicitud al servidor Jobe. ';
$string['errorstring-overload'] = 'El trabajo no pudo ejecutarse debido a sobrecarga del servidor. ¿Intentás nuevamente en breve?';
$string['errorstring-pastenotfound'] = 'Solicitando estado de trabajo inexistente';
$string['errorstring-wronglangid'] = 'Se solicitó un lenguaje inexistente';
$string['errorstring-accessdenied'] = 'Acceso al sandbox denegado';
$string['errorstring-submissionlimitexceeded'] = 'Límite de envíos al sandbox alcanzado';
$string['errorstring-submissionfailed'] = 'Falló el envío al sandbox';
$string['errorstring-unknown'] = 'Error inesperado al ejecutar tu código. El servidor sandbox puede estar caído o sobrecargado. ¿Intentás nuevamente en breve?';

// Errores del servicio web para el área de visualización de salida.
$string['error_access_denied'] = 'Acceso al servidor sandbox denegado';
$string['error_excessive_output'] = 'Salida excesiva';
$string['error_json_params'] = 'Los parámetros establecidos no están en formato JSON correcto';
$string['error_jobe_unknown'] = 'Error desconocido del servidor Jobe';
$string['error_memory_limit'] = 'Límite de memoria excedido';
$string['error_sandbox_server_overload'] = 'Sobrecarga del servidor Jobe';
$string['error_submission_limit_reached'] = 'Límite de envíos al sandbox Jobe alcanzado';
$string['error_timeout'] = 'Límite de tiempo excedido';
$string['error_unknown_language'] = 'Se solicitó un lenguaje desconocido';
$string['error_unknown_runtime'] = 'Error de ejecución desconocido';

$string['event_sandboxwebserviceexec'] = 'Ejecución en sandbox CR';
$string['event_sandboxwebserviceexec_desc'] = 'Se ejecutó un trabajo a través del servicio web del sandbox de CodeRunner.';

$string['exit_fullscreen'] = 'Salir de pantalla completa';
$string['expand'] = 'Expandir';
$string['expandtitle'] = 'Mostrar categorías de preguntas';
$string['expected'] = 'Salida esperada';
$string['expectedcolhdr'] = 'Esperado';
$string['expected_help'] = 'La salida esperada de la prueba. La plantilla accede a ella como {{TEST.expected}}.';
$string['exportthisquestion'] = 'Exportar esta pregunta';
$string['exportthisquestion_help'] = 'Esto creará un archivo de exportación XML de Moodle que contiene solo esta pregunta. Un ejemplo de cuándo es útil es si creés que esta pregunta demuestra un error en CodeRunner que querés reportar a los desarrolladores.';
$string['extra'] = 'Datos extra de la plantilla';
$string['extra_help'] = 'Un campo de texto extra a veces útil para uso de la plantilla, accedido como {{TEST.extra}}';
$string['extractcodefromjson'] = "Compatible con Ace/Scratchpad";

$string['fail'] = 'Falló';
$string['fails'] = 'fallas';
$string['failedhidden'] = 'Tu código falló uno o más casos de prueba ocultos.';
$string['failedntests'] = 'Falló {$a->numerrors} prueba(s)';
$string['failedtesting'] = 'Evaluación fallida.';
$string['feedback'] = 'Devolución';
$string['feedback_quiz'] = 'Definido por el cuestionario';
$string['feedback_show'] = 'Forzar mostrar';
$string['feedback_hide'] = 'Forzar ocultar';
$string['feedback_help'] = 'Elegí "Definido por el cuestionario" para permitir que las opciones de revisión del cuestionario (específicamente la configuración "Devolución específica") controlen la visualización de la tabla de resultados, "Forzar mostrar" para mostrar la tabla de resultados independientemente, y "Forzar ocultar" para ocultarla independientemente.';
$string['fileheader'] = 'Archivos de soporte';
$string['filenamesexplain'] = 'Descripción';
$string['filenamesregex'] = 'Expresión regular';
$string['filloutoneanswer'] = 'Debés ingresar código fuente que satisfaga la especificación. El código que ingresés se ejecutará para determinar su corrección y se otorgará una calificación en consecuencia.';
$string['firstfailure'] = 'Primer caso de prueba fallido: {$a}';
$string['forexample'] = 'Por ejemplo';

$string['fullscreen'] = 'Pantalla completa';
$string['gapfillerui_delimiters_descr'] = 'Un array de 2 elementos con las cadenas usadas para abrir y cerrar la descripción del hueco';
$string['gapfillerui_ui_source_descr'] = '"globalextra" para tomar el HTML a mostrar del campo globalextra, o "test0" para tomarlo del campo testcode de la primera prueba';
$string['gapfillerui_sync_interval_secs_descr'] = 'El intervalo de tiempo en segundos entre llamadas para sincronizar el contenido de la UI de vuelta a la respuesta de la pregunta. 0 para no sincronizar automáticamente.';

$string['giveup'] = 'Botón Detener';
$string['giveup_aftermaxmarks'] = 'Disponible una vez que la calificación no pueda mejorarse';
$string['giveup_always'] = 'Siempre disponible';
$string['giveup_help'] = 'Si esta opción está habilitada, los estudiantes verán un botón para dejar de interactuar con la pregunta y mostrar la devolución general en su lugar.

El botón "Detener y leer la devolución final" puede mostrarse desde el principio, o solo una vez que el estudiante ya no pueda mejorar su calificación, debido al régimen de penalidades.';
$string['giveup_never'] = 'Nunca disponible';

$string['globalextra'] = 'Extra global';
$string['globalextra_help'] = 'Un campo de texto de uso general para los autores de plantillas, como el campo extra de cada caso de prueba, pero global a todas las pruebas. Disponible para el autor de la plantilla como {{ QUESTION.globalextra }}.';
$string['graphhelp'] = '- Hacé doble clic en un espacio en blanco para crear un nuevo nodo/estado.
- Hacé clic en un enlace/nodo y presioná la tecla Suprimir para eliminarlo (o Function-Delete en Mac).
- Hacé doble clic en un nodo existente para "marcarlo", por ejemplo, como estado de aceptación en Máquinas de Estado Finito (MEF). Doble clic nuevamente para desmarcarlo.
- Hacé clic y arrastrá para mover un nodo.
- Alt+clic (o Ctrl+Alt+clic) y arrastrá para mover un (sub)grafo.
- Shift+clic dentro de un nodo y arrastrá a otro para crear un enlace.
- Shift+clic en un espacio en blanco y arrastrá a un nodo para crear un enlace de inicio (solo MEF).
- Hacé clic y arrastrá un enlace para cambiar su curvatura.
- Hacé clic en un enlace/nodo para editar su texto.
- Hacé clic en el texto de un enlace y arrastrá para moverlo.
- Escribir _ seguido de un dígito hace que ese dígito sea un subíndice.
- Escribir \\lambda crea λ; \\epsilon crea ε (y de manera similar para \\alpha, \\beta, etc.).
- Ctrl+Z para deshacer y Ctrl+Y o Ctrl+Shift+Z para rehacer.';
$string['goodemptyprecheck'] = 'Aprobado';
$string['gotcolhdr'] = 'Obtenido';
$string['grader'] = 'Calificador';
$string['grading'] = 'Calificación';
$string['gradingcontrols'] = 'Controles de calificación';
$string['gradingcontrols_help'] = 'El calificador "coincidencia exacta" predeterminado
otorga calificaciones solo si la salida de la ejecución coincide exactamente con el valor esperado definido
por el caso de prueba. Se elimina el espacio en blanco al final de todas las líneas, y se eliminan las líneas en blanco al final, antes de
realizar el test de igualdad.

El calificador de casi-igualdad es similar excepto que también
colapsa múltiples espacios y tabulaciones a un solo espacio, elimina todas las líneas en blanco
y convierte las cadenas a minúsculas.

El calificador de "expresión regular" usa el campo "esperado"
del caso de prueba como expresión regular (sin delimitadores tipo PERL)
y verifica la salida para ver si se puede encontrar una coincidencia con el resultado esperado en cualquier parte de la salida. Por
ejemplo, un valor esperado de \'ab.*z\' coincidiría con cualquier salida que contenga
los caracteres \'ab\' en cualquier parte de la salida y un carácter \'z\' en algún lugar más adelante.
Para forzar la coincidencia de toda la salida, comenzá y terminá la expresión regular
con \'\A\' y \'\Z\' respectivamente. La coincidencia de expresión regular usa opciones MULTILINE
y DOTALL.

La opción "calificador de plantilla" asume que la salida
del programa es en realidad un resultado de calificación, es decir, que la plantilla prueba *y califica* la respuesta del estudiante.
La única salida de tal programa de plantilla debe ser un registro codificado en JSON.

Si la plantilla es una plantilla por-caso-de-prueba (es decir, no un combinador), la cadena JSON debe describir una fila de la
tabla de resultados y debe contener al menos un campo \'fraction\', que se multiplica por TEST.mark para decidir cuántos
puntos se otorgan al caso de prueba. Generalmente también debe contener un campo \'got\',
que es el valor mostrado en la columna \'Obtenido\' de la tabla de resultados.
Las demás columnas de la tabla de resultados (testcode, stdin, expected) también pueden
definirse por el programa calificador de plantilla y se usarán en lugar de los valores del
caso de prueba. Como ejemplo, si la salida del programa es la cadena
<code>{"fraction":0.5, "got": "¡La mitad de las respuestas fueron correctas!"}</code>, se otorgaría la mitad de los puntos
para ese caso de prueba particular y la columna \'Obtenido\' mostraría el
texto "¡La mitad de las respuestas fueron correctas!". Se pueden agregar otras columnas a la tabla de resultados
agregando atributos adicionales al registro JSON y también al campo Columnas de Resultados de la pregunta.

Si la plantilla es un combinador, la cadena JSON de salida del calificador de plantilla
debe contener nuevamente un campo \'fraction\', esta vez para la calificación total,
y puede contener cero o más de \'prologuehtml\', \'testresults\',
\'epiloguehtml\', \'columnformats\', \'showoutputonly\', \'showdifferences\'
y \'graderstate\'.
Los campos \'prologuehtml\' y \'epiloguehtml\' son HTML
que se muestra respectivamente antes y después de la tabla de resultados (opcional). El
campo \'testresults\', si se proporciona, es una lista de listas usada para mostrar algún tipo de tabla de resultados. La primera fila es la fila de encabezado de columnas y todas las demás filas
definen el cuerpo de la tabla. Existen dos valores especiales para el encabezado de columna: \'iscorrect\'
e \'ishidden\'. La(s) columna(s) \'iscorrect\' se usan para mostrar cruces o
ticks para 0 y 1 respectivamente. La columna \'ishidden\' no se
muestra realmente, pero los valores 0 o 1 en la columna pueden usarse para activar y
desactivar la visibilidad de filas. Los estudiantes no ven las filas ocultas, pero los calificadores y otro
personal sí. Si se proporciona una tabla \'testresults\', opcionalmente también puede proporcionarse
un campo \'columnformats\'. Este debe ser una lista de cadenas, una por columna, excluyendo las columnas \'iscorrect\' e \'ishidden\'. Las cadenas especifican el formato a usar para mostrar los valores de las celdas;
actualmente los únicos formatos admitidos son \'%s\' para una visualización de cadena normal (que se sanea y envuelve en un elemento \'pre\') y \'%h\' para un
valor HTML que no debe procesarse más antes de su visualización.
El campo \'showdifferences\' activa la visualización de un botón \'Mostrar Diferencias\'
después de la tabla de resultados si la fracción de calificación otorgada no es 1.0.
El campo \'showoutputonly\', si es verdadero, se usa cuando la pregunta se va a
usar solo para mostrar la salida y quizás imágenes de una ejecución, sin calificación.
La variable \'graderstate\' es un valor de cadena que el autor de la pregunta puede
usar para pasar información de calificación entre intentos de pregunta. Si se incluye
en la respuesta de calificación a un envío, estará disponible en el próximo
envío como la variable Twig \'QUESTION.stepinfo.graderstate\'.
';
$string['graph_ui_invalidserialisation'] = 'GraphUI: serialización inválida';
$string['graphui_isfsm_descr'] = 'Verdadero si el grafo representa una Máquina de Estado Finito, en cuyo caso puede contener un arco entrante desde ningún lugar (el arco de inicio) y puede tener nodos \'aceptores\'';
$string['graphui_isdirected_descr'] = 'Verdadero si los arcos son dirigidos';
$string['graphui_noderadius_descr'] = 'El radio de un nodo en píxeles';
$string['graphui_fontsize_descr'] = 'El tamaño de fuente en puntos usado para las etiquetas de nodos y arcos.';
$string['graphui_helpmenutext_descr'] = 'Texto que, si no está vacío, reemplaza el texto del menú de ayuda estándar definido en las cadenas de idioma de CodeRunner';
$string['graphui_textoffset_descr'] = 'El desplazamiento en píxeles de la etiqueta de un enlace desde su enlace (obsoleto - usá arrastre en su lugar).';
$string['graphui_locknodepositions_descr'] = 'Si es verdadero, impide al usuario mover nodos. Útil cuando el cuadro de respuesta está precargado con un grafo que el estudiante debe anotar cambiando etiquetas de nodos o arcos, o agregando/eliminando arcos. Nota: los nodos aún pueden agregarse y eliminarse. Ver locknodeset.';
$string['graphui_locknodeset_descr'] = 'Si es verdadero, impide al usuario agregar o eliminar nodos o cambiar el tipo de nodo entre aceptores y no-aceptores.';
$string['graphui_locknodelabels_descr'] = 'Si es verdadero, impide al usuario editar las etiquetas de los nodos. Esto también impedirá que los nuevos nodos tengan etiquetas no vacías.';
$string['graphui_lockedgepositions_descr'] = 'Si es verdadero, impide al usuario arrastrar arcos para cambiar su curvatura. Posiblemente útil si el cuadro de respuesta está precargado con un grafo que el estudiante debe anotar. También asegura que los arcos agregados por un estudiante sean rectos. Ver lockedgeset.';
$string['graphui_lockedgeset_descr'] = 'Si es verdadero, impide al usuario agregar o eliminar arcos.';
$string['graphui_lockedgelabels_descr'] = 'Verdadero para impedir al usuario editar las etiquetas de los arcos. Esto también impide que los nuevos arcos tengan etiquetas.';
$string['hidden'] = 'Oculto';
$string['hidecheck'] = 'Ocultar verificación';
$string['hidedetails'] = 'Ocultar detalles';
$string['hidedifferences'] = 'Ocultar diferencias';
$string['HIDE'] = 'Ocultar';
$string['HIDE_IF_FAIL'] = 'Ocultar si falla';
$string['HIDE_IF_SUCCEED'] = 'Ocultar si pasa';
$string['hiderestiffail'] = 'Ocultar el resto si falla';
$string['hoisttemplateparams'] = 'Elevar parámetros de plantilla';
$string['howtogetmore'] = 'Para información más detallada, guardá la pregunta con "Validar al guardar" desmarcado y probá manualmente';
$string['htmlui_html_src_descr'] = 'Establece la fuente del código HTML. Debe ser "globalextra" o "prototypeextra".';
$string['htmlui_sync_interval_secs_descr'] = 'El intervalo de tiempo en segundos entre llamadas para sincronizar el contenido de la UI de vuelta a la respuesta de la pregunta. 0 para no sincronizar automáticamente.';
$string['htmlui_enable_in_editor_descr'] = 'Si es verdadero, usa la UI para mostrar la respuesta de muestra y el contenido previo de la respuesta dentro del formulario de edición de pregunta, en lugar de la versión serializada. Establecelo en falso si se usa Twig en el campo de fuente HTML.';
$string['htmluiloadfail'] = 'El plugin de UI HTML no pudo inicializarse. Probablemente la cadena de estado JSON es inválida.';

$string['illegaluiparamname'] = 'Los siguientes no son parámetros válidos para la UI {$a->uiname}: ';
$string['iscombinatortemplate'] = 'Es combinador';
$string['ideone_user'] = 'Usuario del servidor Ideone';
$string['ideone_user_desc'] = 'El nombre de usuario para usar al conectarse al servidor Ideone obsoleto (si el sandbox Ideone está habilitado)';
$string['ideone_pass'] = 'Contraseña del servidor Ideone';
$string['ideone_pass_desc'] = 'La contraseña para usar al conectarse al servidor Ideone obsoleto (si el sandbox Ideone está habilitado)';
$string['info_unavailable'] = 'La información del tipo de pregunta no está disponible para preguntas personalizadas.';
$string['illegalformat'] = 'Formato ilegal ({$a->format}) en columnformats';
$string['inputcolhdr'] = 'Entrada';
$string['insufficientattachments'] = 'No hay suficientes adjuntos, se requieren {$a}.';
$string['is_prototype'] = 'Usar como prototipo';

$string['jobe_apikey'] = 'Clave API de Jobe';
$string['jobe_apikey_desc'] = 'La clave API a incluir en todas las solicitudes REST al servidor Jobe (si es requerida). Máximo 40 caracteres. Dejalo en blanco para omitir la clave API de las solicitudes.';
$string['jobe_host'] = 'Servidor Jobe';
$string['jobe_host_desc'] = 'El nombre de host del servidor Jobe más el número de puerto si es diferente al puerto 80, por ejemplo jobe.algun-lugar.edu:4010. La URL para la solicitud a Jobe se obtiene por defecto prefijando esta cadena con http:// y agregando /jobe/index.php/restapi/<MÉTODO_REST>. Podés especificar el protocolo https:// delante del nombre de host si el servidor Jobe está detrás de un proxy inverso que actúa como terminación SSL. Se pueden especificar múltiples servidores Jobe separados por punto y coma para manejar cargas más altas: se elige uno al azar.';
$string['jobe_host_ws'] = 'Servidor Jobe forzado para servicios web';
$string['jobe_host_ws_desc'] = 'Solo se usa cuando el "Modo de servidor Jobe para servicios web" (arriba) está configurado como Forzado. Uno o más servidores Jobe separados por punto y coma (se elige uno al azar para cada solicitud), que siempre se usarán para cada llamada al servicio web del sandbox, independientemente de lo que solicite el llamador.';
$string['jobe_warning_html'] = "<p style='background-color:yellow'>Ejecutándose en el servidor Jobe de la Universidad de Canterbury. Esto es solo para pruebas iniciales. Por favor configurá tu propio servidor Jobe lo antes posible.</p>";
$string['jobe_canterbury_html'] = "<p style='color:gray; font-style:italic; font-size:smaller'>Ejecutado en el servidor Jobe de la Universidad de Canterbury.</p>";

$string['language'] = 'Lenguaje del sandbox';
$string['languages'] = 'Lenguajes';
$string['languages_help'] = 'El lenguaje del sandbox es el lenguaje de computadora usado
para ejecutar el envío. Generalmente no es necesario modificarlo del valor en la
plantilla padre; modificalo bajo tu propio riesgo.

El lenguaje Ace es el
lenguaje usado por el editor de código Ace (si está habilitado) para la respuesta del estudiante.
Por defecto es igual al lenguaje del sandbox; ingresá un valor diferente
aquí solo si el lenguaje de la plantilla es diferente del lenguaje que
se espera que el estudiante escriba (por ejemplo, si se usa una plantilla de Python para
preprocesar el programa C de un estudiante y luego ejecutarlo en un subproceso).

Las preguntas multilenguaje, es decir, preguntas que los estudiantes pueden responder
en más de un lenguaje, se habilitan estableciendo el lenguaje Ace en una lista separada por comas de lenguajes. Se presentará a los estudiantes un menú desplegable para seleccionar
el lenguaje en el que está escrita su respuesta. Si exactamente uno de los lenguajes
tiene un asterisco (\'\*\') agregado, ese lenguaje se elige como lenguaje predeterminado,
que se selecciona como estado inicial del menú desplegable. Por ejemplo,
un valor de lenguaje Ace de "C,C++,Java\*,Python3" permitiría a los estudiantes enviar en
C, C++, Java o Python3, pero el menú desplegable mostraría inicialmente Java que
sería el predeterminado. Si no se especifica ningún predeterminado, el
estado inicial del desplegable está vacío y el estudiante debe elegir un lenguaje.
Las preguntas multilenguaje requieren una plantilla especial que usa la variable de plantilla {{ANSWER\_LANGUAGE}}
para controlar cómo ejecutar el código del estudiante. Ver el tipo de pregunta multilenguaje de muestra incorporado. La variable {{ANSWER\_LANGUAGE}} se define
<i>solo</i> para preguntas multilenguaje.

Si el autor desea proporcionar una respuesta de muestra a una pregunta multilenguaje,
debe escribirla en el lenguaje predeterminado, si se especifica, o en el
primero de los lenguajes permitidos en caso contrario.';

$string['languageselectlabel'] = 'Lenguaje';
$string['legacyuiparams'] = 'Los parámetros de UI ya no pueden definirse dentro del campo de parámetros de plantilla. Por favor mové los siguientes al campo de parámetros de UI: ';
$string['legacyuiparams2'] = 'Los parámetros de UI ya no pueden definirse dentro del campo de parámetros de plantilla. Por favor mové los siguientes al campo de parámetros de UI, eliminando el prefijo \'{$a->uiname}_\': ';
$string['listprototypeduplicates'] = 'ID de pregunta: {$a->id} <ul><li>Nombre: {$a->name}</li><li>Categoría: {$a->category}</li></ul>';
$string['loadprototypeerror'] = 'Revertido al tipo de pregunta: \'{$a->oldtype}\' <br>No se pudo cargar el tipo de pregunta \'{$a->crtype}\' ya que el prototipo no es único en las siguientes preguntas:</p>{$a->outputstring}';
$string['mark'] = 'Calificación';
$string['marking'] = 'Asignación de calificación';
$string['markinggroup'] = 'Calificación';
$string['markinggroup_help'] = 'Si se marca "Todo o nada", todos los casos de prueba deben ser satisfechos
para que el envío obtenga alguna calificación. De lo contrario, la calificación se obtiene
sumando las calificaciones de todos los casos de prueba que pasan
y expresándola como fracción de la calificación máxima posible.
Las calificaciones por caso de prueba sólo pueden especificarse si la casilla todo-o-nada
está desmarcada. Si se usa un calificador de plantilla que otorga
calificaciones parciales a los casos de prueba, "Todo o nada" generalmente debería estar desmarcado.

El régimen de penalidades obligatorio es una lista separada por comas de penalidades (cada una en porcentaje)
a aplicar a envíos sucesivos. Estas son absolutas, no acumulativas. Como
caso especial, la última penalidad puede ser \'...\' para significar "extender las dos
penalidades anteriores como una progresión aritmética hasta 100". Por ejemplo,
<code>0,5,10,30,...</code> es equivalente a <code>0,5,10,30,50,70,90,100</code>.
Si hay más envíos que penalidades definidas, se usa el último valor.
Se pueden usar espacios en lugar de comas como separador.

El régimen de penalidades predeterminado puede establecerse a nivel de sitio por un administrador del sistema usando
Administración del sitio > Plugins > Tipos de pregunta > CodeRunner.

Establecé el régimen de penalidades en \'0\' para cero penalidades en todos los envíos.

El régimen de penalidades se ignora y no se aplican penalidades si el cuestionario se
ejecuta usando el comportamiento \'Adaptativo (sin penalidades)\'.';
$string['maxfilesize'] = 'Tamaño máximo de archivo permitido (bytes)';
$string['maxfilesize_help'] = 'Seleccioná el tamaño máximo de subida de archivo (bytes). Permitir subidas de archivos grandes con clases grandes puede impactar el rendimiento y el espacio en disco en los servidores Moodle y Jobe.';
$string['memorylimit'] = 'Límite de memoria (MB)';
$string['coderunner:management'] = 'Acceder al panel de administración de CodeRunner';
$string['mgmt_navlink'] = 'Administración CodeRunner';
$string['mgmt_needs_courseid'] = 'Esta página debe accederse a través del enlace de administración de CodeRunner en la navegación de tu curso, no directamente por URL. Por favor ir a tu curso y usá el enlace desde allí.';
$string['mgmt_cat_analytics_desc'] = 'Herramientas para analizar la participación de los estudiantes y el rendimiento en los cuestionarios.';
$string['mgmt_cat_analytics_title'] = 'Analítica';
$string['mgmt_cat_dataexport_desc'] = 'Herramientas para exportar datos de intentos de cuestionarios para análisis e investigación.';
$string['mgmt_cat_dataexport_title'] = 'Exportación de Datos';
$string['mgmt_cat_maintenance_desc'] = 'Herramientas para mantener bancos de preguntas e integridad de la base de datos.';
$string['mgmt_cat_maintenance_title'] = 'Mantenimiento';
$string['mgmt_cat_prototype_desc'] = 'Herramientas para gestionar y analizar prototipos de preguntas de CodeRunner.';
$string['mgmt_cat_prototype_title'] = 'Gestión de Prototipos';
$string['mgmt_cat_testing_desc'] = 'Herramientas para probar preguntas y explorar bancos de preguntas.';
$string['mgmt_cat_testing_title'] = 'Prueba y Validación';
$string['mgmt_intro'] = 'Punto de acceso central para las herramientas de administración y gestión de CodeRunner. Seleccioná una categoría a continuación para acceder a las herramientas que necesitás.';
$string['mgmt_open_tool'] = 'Abrir herramienta →';
$string['mgmt_page_heading'] = 'Panel de Administración de CodeRunner';
$string['mgmt_page_title'] = 'Administración CodeRunner';
$string['mgmt_tool_analytics_studenttime_desc'] = 'Estima el tiempo en servidor de cada estudiante en un curso, basándose en los eventos del registro de Moodle. Se asume que el estudiante está inactivo cuando el tiempo entre accesos supera el umbral de inactividad dado. Filtrá por actividad, grupo y rango de fechas.';
$string['mgmt_tool_analytics_studenttime_title'] = 'Tiempo de estudiante en servidor';
$string['mgmt_tool_analytics_quiztrajectory_desc'] = 'Visualizá la puntuación del estudiante en un cuestionario seleccionado a lo largo del tiempo. Tiene sentido solo para cuestionarios con comportamiento Adaptativo. Las líneas punteadas verticales muestran cuándo el estudiante tomó un descanso mayor al umbral de inactividad dado.';
$string['mgmt_tool_analytics_quiztrajectory_title'] = 'Trayectoria de Puntuación del Cuestionario';
$string['mgmt_tool_bulktester_desc'] = 'Probá múltiples preguntas de CodeRunner en masa para verificar que funcionen correctamente. Ejecutá todas las pruebas para subconjuntos seleccionados de preguntas y verá resultados detallados.';
$string['mgmt_tool_bulktester_title'] = 'Evaluador Masivo';
$string['mgmt_tool_cachepurge_desc'] = 'Limpiá el caché de ejecuciones de trabajos de CodeRunner para los cursos o contextos seleccionados. Reduce el uso de espacio en disco. Requerido después de actualizaciones en los servidores Jobe que puedan alterar los resultados.';
$string['mgmt_tool_cachepurge_title'] = 'Purga del Caché de Ejecuciones';
$string['mgmt_tool_deleteold_desc'] = 'Limpiá bancos de preguntas sobrecargados eliminando versiones antiguas de preguntas, conservando solo la versión más reciente de cada pregunta (más las que estén explícitamente en uso por cuestionarios). Funciona para todos los tipos de preguntas. Solo para uso de administradores.';
$string['mgmt_tool_deleteold_title'] = 'Eliminar Versiones Antiguas de Preguntas';
$string['mgmt_tool_downloadattempts_anon_desc'] = 'Exportá datos anonimizados de intentos de cuestionarios para investigación. Elimina información de identificación personal para su uso en estudios sujetos a aprobación ética.';
$string['mgmt_tool_downloadattempts_anon_title'] = 'Descargar Intentos de Cuestionario (Anonimizados)';
$string['mgmt_tool_downloadattempts_desc'] = 'Exportá datos de intentos de cuestionarios para análisis. Descargá envíos de estudiantes, respuestas de código y resultados en varios formatos para revisión de calificaciones y análisis.';
$string['mgmt_tool_downloadattempts_title'] = 'Descargar Intentos de Cuestionario';
$string['mgmt_tool_prototypeusage_desc'] = 'Analizá qué prototipos se usan en un banco de preguntas o contexto de preguntas seleccionado. Verá estadísticas de uso e identificará prototipos no utilizados dentro del contexto seleccionado.';
$string['mgmt_tool_prototypeusage_title'] = 'Uso de Prototipos';
$string['mgmt_tool_questionbrowser_desc'] = 'Explorá y buscá preguntas de CodeRunner. Verá el texto de la pregunta, la respuesta, las etiquetas y el uso en cuestionarios. Obtenés una vista previa de preguntas o editálas en el banco de preguntas. Útil para encontrar y revisar preguntas.';
$string['mgmt_tool_questionbrowser_title'] = 'Explorador de Preguntas CodeRunner';
$string['missinganswers'] = 'respuestas faltantes';
$string['missingorbadfraction'] = 'Fracción incorrecta o faltante en la salida del calificador de plantilla. La salida fue: {$a->output}';
$string['missingoutput'] = 'Debés proporcionar la salida esperada de este caso de prueba.';
$string['missingprototype'] = 'Esta pregunta fue definida de tipo \'{$a->crtype}\' pero el prototipo no existe o no está disponible en este contexto. Deberías Cancelar e intentar (re)instalar el prototipo.
¡Procedé a editar solo si sabés lo que estás haciendo!';
$string['missingprototypes'] = 'Prototipos faltantes';
$string['missingprototypewhenrunning'] = 'Pregunta dañada (prototipo faltante o duplicado \'{$a->crtype}\'). No se puede ejecutar.';
$string['missinguiparams'] = 'Los siguientes parámetros de UI son requeridos pero no están definidos: ';
$string['multipledefaults'] = 'Como máximo un lenguaje puede seleccionarse como predeterminado';
$string['multipleprototypes'] = 'Se encontraron múltiples prototipos para \'{$a->crtype}\'';
$string['mustrequirefewer'] = 'No podés requerir más adjuntos de los que permitís.';

$string['nearequalitygrader'] = 'Coincidencia casi exacta';
$string['nodetailsavailable'] = 'Seleccioná un tipo de pregunta para ver ayuda detallada.';
$string['nouiparameters'] = 'La UI {$a->uiname} no acepta parámetros.';
$string['noqtype'] = 'No se seleccionó ningún tipo de pregunta';
$string['nolanguage'] = 'Por favor seleccioná primero el lenguaje';
$string['morehidden'] = 'También fallaron algunos casos de prueba ocultos.';
$string['noerrorsallowed'] = 'Tu código debe pasar todas las pruebas para obtener calificación. Intentá nuevamente.';
$string['nonnumericmark'] = 'Calificación no numérica';
$string['nosampleanswer'] = 'Sin respuesta de muestra';
$string['nooutput'] = '< ¡Sin salida! >';
$string['negativeorzeromark'] = 'La calificación debe ser mayor que cero';

$string['options'] = 'Opciones';
$string['ordering'] = 'Ordenamiento';
$string['bulktestoverallresults'] = 'Resultados generales';
$string['overloadoninit'] = 'La sobrecarga del servidor sandbox impidió la inicialización de la pregunta';

// Errores del Área de Visualización de Salida (usados en la UI Scratchpad). Ver outputdisplayarea.js.
$string['outputdisplayarea_invalid_mode'] = 'Modo de visualización de salida inválido:';
$string['outputdisplayarea_invalid_json'] = 'Error al parsear JSON. Salida del wrapper:';
$string['outputdisplayarea_missing_json_fields'] = 'Al JSON de visualización de salida le faltan campos requeridos:';
$string['outputdisplayarea_missing_image_extension'] = 'No se puede mostrar la imagen; incluí la extensión del archivo en el nombre:';

$string['passes'] = 'pasa';
$string['penaltyregime'] = '(régimen de penalidades: {$a} %)';
$string['penaltyregimelabel'] = 'Régimen de penalidades:';
$string['pass'] = 'Pasó';
$string['pluginname'] = 'CodeRunner';
$string['pluginnameadding'] = 'Agregando una pregunta CodeRunner';
$string['pluginnameediting'] = 'Editando una pregunta CodeRunner';
$string['pluginnamesummary'] = 'CodeRunner: ejecuta código enviado por estudiantes en un sandbox';
$string['pluginname_help'] = 'Usá el cuadro combinado "Tipo de pregunta" para seleccionar el
lenguaje de computadora y el tipo de pregunta que se usará para ejecutar el envío del estudiante.
Especificá el problema para el que el estudiante debe escribir código, luego definí
un conjunto de pruebas a ejecutar en el envío del estudiante.';
$string['pluginname_link'] = 'question/type/coderunner';
$string['precheck'] = 'Preverificación';
$string['precheck_disabled'] = 'Deshabilitada';
$string['precheck_empty'] = 'Vacío';
$string['precheck_examples'] = 'Ejemplos';
$string['precheck_selected'] = 'Seleccionado';
$string['precheck_all'] = 'Todo';
$string['precheck_help'] = 'Establece qué botones están disponibles para que los estudiantes envíen respuestas. Generalmente se muestra al menos un botón Verificar, pero esto puede
ocultarse (por ejemplo, para usar en contextos de Devolución diferida) si se marca <i>Ocultar verificación</i>.

Si la preverificación está habilitada, los estudiantes tendrán un botón extra a la izquierda del
botón de verificación habitual para darles una ejecución sin penalidad para verificar su código contra
un subconjunto de los casos de prueba de la pregunta. Entonces:<ul>
<li>Si se selecciona "Vacío", se hará una sola ejecución
con la plantilla por-caso-de-prueba usando un caso de prueba en el que todos los
campos (testcode, stdin, expected, etc.) son la cadena vacía. Una salida no vacía
se considera un fallo de preverificación. Usar con precaución:
algunos tipos de pregunta no manejarán esto correctamente, por ejemplo, preguntas de escribir-un-programa
que generan salida.
</li><li>Si se selecciona "Ejemplos", el código se
probará contra todas las pruebas para las cuales se ha marcado \'use_as_example\'.
</li><li>Si se selecciona "Seleccionado", se agrega un elemento extra de UI a cada caso de prueba
para permitir al autor seleccionar un subconjunto específico de las pruebas.
</li><li>Si se selecciona "Todo", se ejecutan todos los casos de prueba (aunque su comportamiento podría
ser diferente de la Verificación normal, si el código de la plantilla así lo elige).
</ul>
La plantilla puede verificar si la ejecución es una preverificación usando el
parámetro Twig {{ IS_PRECHECK }}, que es "1" durante las preverificaciones y
"0" en caso contrario.';
$string['precheck_only'] = 'Solo preverificación';
$string['precheckingemptyset'] = '¡Preverificando ejemplos, pero no hay ninguno!';
$string['privacy:metadata'] = 'El plugin de tipo de pregunta CodeRunner no almacena datos personales.';
$string['proceed_at_own_risk'] = '¿Editando un prototipo de pregunta incorporado?! ¡Procedé bajo tu propio riesgo!';
$string['prototypecontrols'] = 'Prototipado';
$string['prototypeexists'] = 'Este es un prototipo; no se puede cambiar el tipo de pregunta.';
$string['prototypeextra'] = 'Extra del prototipo';
$string['prototypeextra_help'] = 'Un campo de texto de uso general para los autores de tipos de pregunta, como el extra global, pero parte del estado del prototipo. Disponible para el autor de la plantilla como {{ QUESTION.prototypeextra }}.';

$string['prototypeusage'] = 'Uso de prototipos de preguntas CodeRunner para el curso {$a}';
$string['prototypeusageindex'] = 'Cursos disponibles';
$string['prototypecontrols_help'] = 'Si "Es prototipo" es verdadero, esta pregunta se convierte en un prototipo para otras preguntas.
Después de guardar, el nombre de tipo de pregunta especificado aparecerá en la lista desplegable
de tipos de pregunta. Las nuevas preguntas basadas en este tipo heredarán por defecto
todos los atributos de personalización especificados para esta pregunta. Los cambios posteriores
a esta pregunta afectarán a todas las preguntas derivadas a menos que estén
ellas mismas personalizadas, lo que rompe la conexión.

La herencia prototípica es
de un solo nivel, por lo que esta pregunta, al guardarse como prototipo, pierde su
conexión con su tipo base original, convirtiéndose en un nuevo tipo base por derecho propio.
Advertencia: al exportar preguntas derivadas, debés asegurarte de que esta
pregunta también esté incluida en la exportación, o la pregunta derivada será
un huérfano cuando se importe a otro sistema. Además, sos responsable de llevar
un registro de qué preguntas usás como prototipos; se recomienda encarecidamente
que renombrés la pregunta a algo como \'PROTOTIPO_para_mi_nuevo_tipo_de_pregunta\'
para facilitar el mantenimiento posterior.';
$string['prototype_error'] = '*** ERROR AL CARGAR PROTOTIPO. ¡NO GUARDES ESTO! ***';
$string['prototype_load_failure'] = 'Error al cargar el prototipo: ';
$string['prototype_missing_alert'] = 'Prototipo faltante: Verificá si el prototipo {$a} existe en este contexto.';
$string['prototype_duplicate_alert'] = 'Prototipo duplicado: Existen duplicados del prototipo {$a}. Solo se puede cargar uno.';
$string['prototypeQ'] = '¿Es prototipo?';

// Cadenas del explorador de preguntas.
$string['qb_add_rule'] = '+ Agregar regla';
$string['qb_advanced_filters'] = 'Filtros avanzados';
$string['qb_advanced_filters_hint'] = 'Construí reglas de filtro complejas con lógica Y/O';
$string['qb_alert_bad_regex'] = 'Patrón de expresión regular inválido';
$string['qb_alert_max_rules'] = 'Se permite un máximo de 6 reglas de filtro avanzado';
$string['qb_alert_no_bank_params'] = 'Faltan parámetros del banco de preguntas';
$string['qb_alert_no_id'] = 'No hay ID de pregunta disponible para la vista previa';
$string['qb_any'] = 'Cualquiera';
$string['qb_apply_filters'] = 'Aplicar filtros';
$string['qb_available_contexts'] = 'Contextos disponibles ({$a})';
$string['qb_browser_heading'] = 'Explorador de preguntas';
$string['qb_browser_title'] = 'Explorador de preguntas - {$a}';
$string['qb_btn_answer'] = 'Respuesta';
$string['qb_btn_bank'] = 'Banco';
$string['qb_btn_close'] = 'Cerrar';
$string['qb_btn_json'] = 'JSON';
$string['qb_btn_preview'] = 'Vista previa';
$string['qb_btn_question'] = 'Pregunta';
$string['qb_clear'] = 'Limpiar';
$string['qb_coderunner_type'] = 'Tipo CodeRunner';
$string['qb_col_actions'] = 'Acciones';
$string['qb_col_category'] = 'Categoría ↕';
$string['qb_col_name'] = 'Nombre ↕';
$string['qb_col_tags'] = 'Etiquetas ↕';
$string['qb_col_usedin'] = 'Usado en ↕';
$string['qb_data'] = 'Datos';
$string['qb_exclude'] = 'Excluir';
$string['qb_export_csv'] = 'Exportar CSV';
$string['qb_export_json'] = 'Exportar JSON';
$string['qb_field'] = 'Campo';
$string['qb_filter_tip'] = 'Tip: Todos los filtros se combinan con lógica Y. Los filtros avanzados ofrecen opciones O.';
$string['qb_filters'] = 'Filtros';
$string['qb_include'] = 'Incluir';
$string['qb_index_instructions'] = '<strong>Instrucciones:</strong> Hacé clic en "Explorar preguntas" para abrir el explorador de preguntas de ese contexto.';
$string['qb_index_intro'] = 'Seleccioná un contexto para explorar preguntas de CodeRunner con metadatos mejorados y capacidades de filtrado.';
$string['qb_index_title'] = 'Explorador de preguntas CodeRunner';
$string['qb_lines_of_code'] = 'Líneas de código';
$string['qb_loaded_questions'] = 'Se cargaron {$a} preguntas';
$string['qb_loading'] = 'Cargando...';
$string['qb_loading_questions'] = 'Cargando preguntas, por favor esperá…';
$string['qb_mode'] = 'Modo';
$string['qb_moodle5_notice'] = 'Se detectó Moodle >= 5.0. Listando por curso y luego banco de preguntas.';
$string['qb_no_answer'] = 'No hay respuesta disponible';
$string['qb_no_matches'] = 'Ninguna pregunta coincide con los filtros actuales.';
$string['qb_no_permission'] = 'No tenés permiso para explorar preguntas en ningún contexto.';
$string['qb_no_questiontext'] = 'No hay texto de pregunta disponible';
$string['qb_regex'] = 'Regex';
$string['qb_regex_hint'] = 'Regex usa sintaxis de JavaScript';
$string['qb_results'] = 'Resultados';
$string['qb_search'] = 'Buscar';
$string['qb_search_placeholder'] = 'subcadena o regex';
$string['qb_shown'] = 'mostradas';
$string['qb_text'] = 'Texto';
$string['qb_text_filter'] = 'Filtro de texto';
$string['qb_tip_preview_question'] = 'Vista previa de pregunta';
$string['qb_tip_regex_input'] = 'Patrón regex de JavaScript (sin distinción de mayúsculas/minúsculas)';
$string['qb_tip_remove_filter'] = 'Eliminar filtro';
$string['qb_tip_remove_rule'] = 'Eliminar regla';
$string['qb_tip_view_answer'] = 'Ver respuesta';
$string['qb_tip_view_in_bank'] = 'Ver en banco de preguntas';
$string['qb_tip_view_json'] = 'Ver JSON';
$string['qb_tip_view_question'] = 'Ver pregunta';
$string['qb_total'] = 'total';
$string['qb_type'] = 'Tipo';
$string['qb_unknown_course'] = 'Curso desconocido ({$a})';
// Fin de cadenas del explorador de preguntas.

$string['qtype_c_function'] = '<p>Un tipo de pregunta para preguntas de C "escribí una función".
Se espera que la respuesta del estudiante sea una función C completa, pero opcionalmente puede
estar precedida por otro código C independiente, como directivas del preprocesador y
funciones de soporte.</p>
<p>El código de prueba para tales preguntas típicamente llama a la función del estudiante con
algunos argumentos de prueba e imprime el resultado, como
<pre>printf("%d\n", algunaFuncionInt(arg1, arg2))</pre>
El campo <i>Esperado</i> del caso de prueba es la salida esperada de la prueba.</p>
<p>
Si no se proporciona entrada estándar para ninguno de los casos de prueba, se construye un único
programa de prueba que consiste en:</p>
<ol>
<li>Los siguientes #includes estándar: stdlib.h, ctype.h, string.h, stdbool.h, math.h</li>
<li>La respuesta del estudiante.</li>
<li>Una secuencia de bloques envueltos en llaves para cada uno de los casos de prueba dados.
Cada bloque contiene solo el código de prueba del caso de prueba. También se agrega una declaración <i>printf</i>
entre bloques de código para imprimir un separador especial que se usa
para dividir la salida en las salidas de los casos de prueba individuales.</li>
</ol>
<p>Sin embargo, si alguno de los casos de prueba tiene entrada estándar no vacía, se ejecutan múltiples programas de prueba,
uno por caso de prueba.
</p><p>El campo <i>extra</i> del caso de prueba se ignora.</p>';

$string['qtype_cpp_function'] = '<p>Un tipo de pregunta para preguntas de C++ "escribí una función".
Se espera que la respuesta del estudiante sea una función C++ completa, pero opcionalmente puede
estar precedida por otro código C++ independiente, como directivas del preprocesador y
funciones de soporte.</p>
<p>En cada caso de prueba, el código de prueba para tales preguntas típicamente llama a la función del estudiante con
algunos argumentos de prueba e imprime el resultado, como
<pre>cout << algunaFuncionInt(arg1, arg2)</pre>
El campo <i>Esperado</i> del caso de prueba es la salida esperada de la prueba.
<p>
Si no se proporciona entrada estándar para ninguno de los casos de prueba, se construye un único
programa de prueba que consiste en:</p>
<ol>
<li>Los siguientes #includes estándar: iostream, fstream, string, math, vector y algorithm</li>
<li><code>using namespace std;</code></li>
<li>La respuesta del estudiante</li>
<li>Una secuencia de bloques envueltos en llaves para cada uno de los casos de prueba dados.
Cada bloque consiste en el campo <i>extra</i> del caso de prueba (generalmente vacío)
seguido del código de prueba. También se agrega una declaración <i>printf</i>
entre bloques de código para imprimir un separador especial que se usa
para dividir la salida en las salidas de los casos de prueba individuales.</li>
</ol>
<p>Sin embargo, si alguno de los casos de prueba tiene entrada estándar no vacía, se ejecutan múltiples programas de prueba, uno por caso de prueba.</p>';

$string['qtype_c_program'] = '<p>Usado para preguntas de C "escribí un programa", donde
no hay código por caso de prueba, y los diferentes casos de prueba simplemente usan
datos de entrada estándar (stdin) diferentes. Se espera que la respuesta del estudiante sea un programa
ejecutable completo, que se ejecuta tal cual, sin modificación por CodeRunner,
una vez por caso de prueba. Los valores del código de prueba y los campos extra de cada
caso de prueba se ignoran.</p><p>Si necesitás establecer argumentos especiales de compilación o enlace
para la pregunta, podés personalizarla (hacé clic en la casilla Personalizar), abrí la sección <i>Personalización avanzada</i> e ingresá valores adecuados en el campo <i>Sandbox &gt; Parámetros</i>. Por ejemplo<pre>
{"linkargs":["-lm"]}</pre>para enlazar con la biblioteca matemática.';

$string['qtype_cpp_program'] = '<p>Usado para preguntas de C++ "escribí un programa", donde
no hay código por caso de prueba, y los diferentes casos de prueba simplemente usan
datos de entrada estándar (stdin) diferentes. Se espera que la respuesta del estudiante sea un programa
ejecutable completo, que se ejecuta tal cual, sin modificación por CodeRunner,
una vez por cada caso de prueba. Los valores del código de prueba y los campos extra de cada
caso de prueba se ignoran.</p>';

$string['qtype_directed_graph'] = '<p>Un tipo de pregunta de Python3 que pide al estudiante dibujar
un grafo dirigido que satisfaga alguna especificación.
<h4>Parámetro de plantilla</h4>
<p><b>extra</b>: puede establecerse como <i>pretest</i> o <i>posttest</i> para ejecutar el código <i>extra</i>
antes/después del código de prueba, respectivamente. Por defecto: <i>posttest</i>.</p>
<h4>Información de uso</h4>
El autor de la pregunta debe escribir
código Python3 para verificar el grafo resultante.</p>';

$string['qtype_java_class'] = '<p>Una pregunta Java de "escribí una clase", donde el estudiante envía
una clase completa como respuesta. Cada prueba típicamente instancia un objeto de la clase especificada
y realiza una o más pruebas sobre él. No es un tipo de pregunta combinador, lo que significa que
cada caso de prueba se ejecuta como un programa de sandbox separado.
</p>';

$string['qtype_java_method'] = '<p>Usado para preguntas Java de "escribí un método" donde
al estudiante se le pide escribir un método que es esencialmente una función independiente.
La prueba suministrada por el autor es típicamente solo una o dos líneas de código que
(aparentemente) simplemente llaman al método suministrado por el estudiante.</p>';

$string['qtype_java_program'] = '<p>Una pregunta Java de "escribí un programa" donde el estudiante
envía un programa completo como respuesta. El programa se compila y ejecuta para cada
caso de prueba. No hay código de prueba, solo datos de entrada stdin de prueba.</p>';

$string['qtype_multilanguage'] = '<p>Un estilo de pregunta "escribí un programa"
en el que el estudiante puede enviar una respuesta en cualquiera de varios
lenguajes diferentes. Los lenguajes C, C++, Java, Python3, PHP y JavaScript (nodejs)
son estándar en los servidores Jobe y deberían funcionar directamente.</p>';

$string['qtype_nodejs'] = '<p>Un tipo de pregunta JavaScript, ejecutado usando nodejs. El
programa de prueba a ejecutar comienza con la respuesta del estudiante. Seguido de
cada uno de los códigos de caso de prueba, con una cadena separadora impresa
entre ellos.</p>';

$string['qtype_octave_function'] = '<p>Un tipo de pregunta que especifica una
función Octave, que el estudiante debe enviar en su totalidad. Cada caso de prueba
típicamente llamará a la función del estudiante con argumentos de prueba e imprimirá
el resultado o algún valor derivado de él.</p>';

$string['qtype_pascal_function'] = '<p>Un tipo de pregunta Pascal donde al estudiante
se le pide escribir un procedimiento o función. El programa a ejecutar consiste en
la respuesta del estudiante seguida del <i>testcode</i> de CodeRunner envuelto
en <code>begin ... end.</code>.</p>';

$string['qtype_pascal_program'] = '<p>Un tipo de pregunta Pascal donde
la respuesta del estudiante es un programa Pascal completo. El programa se compila y ejecuta una vez por
cada caso de prueba, usando la entrada estándar proporcionada en el caso de prueba e
ignorando los campos <i>testcode</i> y <i>extra</i>.</p>';

$string['qtype_php'] = '<p>Una pregunta PHP en la que el envío del estudiante es
código PHP. En el caso más simple, el código del estudiante comenzará con</p><pre>
&lt;?php
</pre>pero <i>no cerrará la etiqueta PHP</i>.</p>';

$string['qtype_python2'] = '<p>Un tipo de pregunta Python2, que puede manejar
preguntas de tipo escribir-una-función, escribir-una-clase o escribir-un-programa. Para cada
caso de prueba, el código de respuesta del estudiante se ejecuta seguido del código de prueba.</p>';

$string['qtype_python3'] = '<p>Un tipo de pregunta Python3, que puede manejar
preguntas de tipo escribir-una-función, escribir-una-clase o escribir-un-programa. Para cada
caso de prueba, el código de respuesta del estudiante se ejecuta seguido del código de prueba.</p>';

$string['qtype_undirected_graph'] = '<p>Un tipo de pregunta de Python3 que pide al estudiante dibujar
un grafo no dirigido que satisfaga alguna especificación.
<h4>Parámetro de plantilla</h4>
<p><b>extra</b>: puede establecerse como <i>pretest</i> o <i>posttest</i> para ejecutar el código <i>extra</i>
antes/después del código de prueba, respectivamente. Por defecto: <i>posttest</i>.</p>
<h4>Información de uso</h4>
<p>El autor de la pregunta debe escribir
código Python3 para verificar el grafo resultante.</p>';

$string['qtype_python3_w_input'] = '<p>Un tipo de pregunta Python3, que puede manejar
preguntas de tipo escribir-una-función, escribir-una-clase o escribir-un-programa. Se diferencia
del tipo de pregunta <i>python3</i> ligeramente más simple en que la función
<i>input</i> habitual de Python3 se reemplaza con una versión personalizada que hace eco de
la entrada estándar a la salida estándar a medida que se consume. Esto resulta en que la salida
imite lo que ven los estudiantes cuando prueban con entrada de teclado.</p>';

$string['qtype_sql'] = '<p>Un tipo de pregunta SQL, usando sqlite3,
ejecutado desde Python3. sqlite3 debe estar instalado en el servidor Jobe para este tipo de pregunta.</p>';

$string['qtypehelp'] = 'Ayuda sobre el tipo de pregunta';
$string['questioncheckboxes'] = 'Personalización';
$string['questioncheckboxes_help'] = 'Para personalizar el tipo de pregunta, por ejemplo para editar
la plantilla de pregunta, la interfaz de usuario o los parámetros del sandbox, hacé clic en la casilla "Personalizar"
y leé la ayuda disponible en los elementos del formulario recién visibles para más
información.

Si se hace clic en la casilla de depuración de plantilla, el programa generado
para cada ejecución del sandbox Jobe se mostrará en la salida.';
$string['questionloaderror'] = 'Error al cargar la pregunta';
$string['questionpreview'] = 'Vista previa de la pregunta';
$string['questiontype'] = 'Tipo de pregunta';
$string['question_type_changed'] = 'Cambiando tipo de pregunta. Hacé clic en Aceptar para recargar los campos de personalización, Cancelar para conservar los personalizados.';
$string['questiontype_help'] = 'Seleccioná el tipo particular de pregunta.

El cuadro combinado selecciona uno de los tipos incorporados, cada uno de los cuales
especifica un lenguaje particular y, a veces, un sandbox en el que
se ejecutará el programa. Cada tipo de pregunta tiene una
plantilla que define cómo se construye el programa ejecutable a partir de los datos del
caso de prueba y la respuesta del estudiante.

La plantilla puede verse y opcionalmente personalizarse haciendo clic en
la casilla "Personalizar".

Si se hace clic en la casilla de depuración de plantilla, el programa generado
para cada caso de prueba se mostrará en la salida.';
$string['questiontypedetails'] = 'Detalles del tipo de pregunta';

$string['questiontype_required'] = 'Debés seleccionar el tipo de pregunta';
$string['qWrongBehaviour'] = 'Por favor usá el Comportamiento Adaptativo para todas las preguntas CodeRunner, o puede haber grandes impactos en el rendimiento. Por ejemplo, todas las preguntas en una página necesitarán ser recalificadas cuando se vuelva a mostrar la página.';

$string['regexgrader'] = 'Expresión regular';
$string['replacedollarscount'] = 'Esta categoría contiene {$a} preguntas CodeRunner.';
$string['replaceexpectedwithgot'] = 'Hacé clic en el botón &lt;&lt; para reemplazar la salida esperada de este caso de prueba con la salida real.';
$string['resultcolumns'] = 'Columnas de resultados';
$string['reset'] = 'Restablecer respuesta';
$string['resethover'] = 'Descartar cambios y restablecer la respuesta al valor precargado original';
$string['resultcolumnheader'] = 'Resultado';
$string['resultcolumns_help'] = 'Por defecto, la tabla de resultados muestra las columnas testcode, stdin, expected y got,
siempre que las columnas no estén vacías. Podés cambiar el predeterminado y/o
los encabezados de columna ingresando un valor para resultcolumns (dejalo en blanco para
el comportamiento predeterminado).

Si se proporciona, el campo resultcolumns debe ser una
lista codificada en JSON de especificadores de columna. Cada especificador de columna es en sí mismo una lista,
típicamente con solo dos o tres elementos. El primer elemento es el encabezado de la columna,
el segundo elemento es el campo del objeto TestResult que se
muestra en la columna y el tercer elemento opcional es una cadena de formato sprintf
usada para mostrar el campo.

Los campos disponibles en el objeto TestResult estándar son: testcode, stdin, expected, got, extra, awarded y mark.
testcode, stdin, expected y extra son los campos del caso de prueba, mientras que got
es la salida real generada, y awarded y mark son la calificación real otorgada
y la calificación máxima para el caso de prueba respectivamente.

Los calificadores de plantilla por prueba pueden
agregar sus propios campos, que también pueden seleccionarse para mostrar. También es
posible combinar múltiples campos en una columna agregando campos extra al
especificador: estos deben preceder al especificador de formato sprintf, que luego se vuelve
obligatorio. Por ejemplo, para mostrar una columna Fracción de Calificación en la forma 0.74/1.00,
se podría usar un especificador de formato de columna de ["Fracción de Calificación", "awarded", "mark",
"%.2f/%.2f"].

Como caso especial adicional, un formato de %h significa que
el campo de resultado de prueba debe tomarse como HTML listo para mostrar y no debe ser
sometido a procesamiento adicional; esto es útil solo con plantillas de calificadores personalizados
que generan salida HTML, como gráficos SVG.

El valor predeterminado de
resultcolumns es [["Prueba", "testcode"],["Entrada", "stdin"], ["Esperado",
"expected"], ["Obtenido", "got"]].

La configuración del campo resultcolumns no tiene efecto si se usa un calificador
de plantilla combinadora. El autor de la pregunta es entonces responsable de formatear
la tabla de resultados de la manera deseada.';
$string['resultcolumnsnotjson'] = 'El campo de columnas de resultados no es una cadena JSON válida';
$string['resultcolumnsnotlist'] = 'El campo de columnas de resultados debe ser una lista codificada en JSON de especificadores de columna';
$string['resultcolumnspecbad'] = 'Se encontró un especificador de columna inválido: cada uno debe ser una lista de dos o más cadenas';
$string['resultstring-norun'] = 'Sin ejecución';
$string['resultstring-compilationerror'] = 'Error de compilación';
$string['resultstring-runtimeerror'] = 'Error de ejecución';
$string['resultstring-timelimit'] = 'Tiempo límite excedido';
$string['resultstring-success'] = 'OK';
$string['resultstring-memorylimit'] = 'Límite de memoria excedido';
$string['resultstring-illegalsyscall'] = 'Llamada de función ilegal';
$string['resultstring-internalerror'] = 'Error de CodeRunner (IE): por favor informá a un tutor';
$string['resultstring-sandboxpending'] = 'Error de CodeRunner (PD): por favor informá a un tutor';
$string['resultstring-sandboxpolicy'] = 'Error de CodeRunner (BP): por favor informá a un tutor';
$string['resultstring-sandboxoverload'] = 'Sobrecarga del servidor sandbox. ¿Quizás intentás nuevamente en breve?';
$string['resultstring-outputlimit'] = 'Salida excesiva';
$string['resultstring-abnormaltermination'] = 'Terminación anormal';
$string['run_failed'] = 'Error al ejecutar las pruebas';

$string['sampleanswerattachments'] = 'Adjuntos de la respuesta de muestra';
$string['sampleanswerattachments_help'] = 'Si la respuesta de muestra necesita archivos adjuntos, subílos acá';
$string['sandboxcontrols'] = 'Sandbox';
$string['sandboxcontrols_help'] = 'Todos los trabajos se ejecutan en el sandbox Jobe, que impone
restricciones de memoria, tiempo de CPU, salida de archivos, etc. Acá es donde ajustás esas restricciones.

\'Límite de tiempo (seg)\' establece el tiempo máximo de CPU en segundos permitido para cada ejecución del sandbox
y \'Límite de memoria (MB)\' establece la memoria máxima que puede usar la ejecución. Una entrada en blanco usa el
valor predeterminado del sandbox (típicamente 5 segundos para el límite de tiempo de CPU y una
cantidad de memoria dependiente del lenguaje), pero los valores predeterminados pueden no ser adecuados para programas
que demandan muchos recursos. Un valor de cero para la memoria máxima hace que no se imponga ningún límite.
La cantidad de memoria especificada aquí es la cantidad total necesaria para
la ejecución, incluidas todas las bibliotecas, intérpretes, VMs, etc.

La entrada \'Parámetros\'
se usa para pasar más datos específicos del sandbox, como opciones de compilación y
claves API. Generalmente debería dejarse en blanco, pero si no está en blanco debe ser un registro JSON válido.
En el caso del sandbox Jobe, los atributos disponibles incluyen
disklimit, streamsize, numprocs, compileargs, linkargs, runargs e interpreterargs. Por
ejemplo <code>{"compileargs":["-std=c89"]}</code> para una pregunta C forzaría el cumplimiento
de C89 y no se usarían otras opciones de C. Consultá la documentación de Jobe para
más detalles.

Es posible seleccionar un servidor Jobe diferente definiendo un parámetro \'jobeserver\'
y también, opcionalmente, un parámetro \'jobeapikey\'.
';
$string['enable_sandbox_ws'] = "Habilitar servicio web del sandbox";
$string['enable_sandbox_ws_desc'] = 'Habilitar el servicio web que permite acceso directo
al servidor sandbox (generalmente Jobe).';
$string['sandboxerror'] = 'Error del sandbox [{$a->sandbox}]: {$a->message}';
$string['sandboxparams'] = 'Parámetros';
$string['seethisquestioninthequestionbank'] = 'Ver esta pregunta en el banco de preguntas';
$string['SHOW'] = 'Mostrar';
$string['showcolumns'] = 'Mostrar columnas:';
$string['showcolumns_help'] = 'Seleccioná qué columnas de la tabla de resultados deben
mostrarse a los estudiantes. Las columnas vacías se ocultarán de todos modos.
Los valores predeterminados son apropiados para la mayoría de los usos.';
$string['showdetails'] = 'Mostrar detalles';
$string['showdifferences'] = 'Mostrar diferencias';
$string['showsource'] = 'Depuración de plantilla';
$string['sourcecodeallruns'] = 'Depuración: código fuente de todas las ejecuciones de prueba';
$string['stdin'] = 'Entrada estándar';
$string['stdin_help'] = 'La entrada estándar para la prueba, vista por la plantilla como {{TEST.stdin}}';
$string['student_answer'] = 'Respuesta del estudiante';
$string['submitbuttons'] = 'Botones de envío';
$string['supportscripts'] = 'Scripts de soporte';
$string['supportscripts_desc'] = 'La <a href="{$a->link}">página de administración de CodeRunner</a> proporciona enlaces a varios scripts de soporte para gestionar preguntas de CodeRunner, incluyendo un evaluador masivo que verifica que las respuestas de muestra de todas las preguntas en un contexto dado estén marcadas correctamente.';
$string['syntax_errors'] = 'Error(es) de sintaxis';

// Texto predeterminado de la UI Scratchpad.
$string['scratchpadui_def_button_name'] = 'Ejecutar';
$string['scratchpadui_def_scratchpad_name'] = 'Borrador';
$string['scratchpadui_def_prefix_name'] = 'Prefijar con la respuesta';
$string['scratchpadui_def_help_text'] = '<p>Podés ingresar código en este panel y hacer clic en "Ejecutar" para ejecutarlo.</p>
<p>Por defecto, el código en este panel se prefija con el contenido del cuadro de respuesta, dándote una manera fácil de probar tu respuesta.</p>
<p>Podés desmarcar la casilla "Prefijar con la respuesta" para ejecutar el código en este panel de forma independiente, por ejemplo para explorar cómo se comportan pequeños fragmentos de código.</p>';
// Descripciones de parámetros de la UI Scratchpad.
$string['scratchpadui_scratchpad_name_descr'] = 'Nombre de visualización del borrador, usado para mostrar/ocultar el borrador.';
$string['scratchpadui_button_name_descr'] = 'Texto del botón Ejecutar.';
$string['scratchpadui_prefix_name_descr'] = 'Texto de la etiqueta de la casilla "Prefijar con la respuesta".';
$string['scratchpadui_run_lang_descr'] = 'Lenguaje usado para ejecutar el código cuando se hace clic en el botón Ejecutar; debe ser el lenguaje en el que está escrito tu wrapper (si aplica).';
$string['scratchpadui_params_descr'] = 'Parámetros para el servicio web del sandbox.';
$string['scratchpadui_output_display_mode_descr'] = 'Controla cómo se muestra la salida del programa en las ejecuciones, hay tres modos:
    <ul>
        <li>text: Muestra la salida como texto, con escape HTML. (predeterminado)</li>
        <li>json: Muestra programas que producen JSON, útil para capturar stdin y mostrar imágenes. (recomendado)</li>
        <li>html: Muestra la salida del programa como HTML sin procesar dentro del área de salida. (avanzado)</li>
    </ul>';
$string['scratchpadui_open_delimiter_descr'] = 'El delimitador de apertura a usar al insertar código de respuesta o del borrador en el wrapper. Reemplazará el valor predeterminado \'{|\'.';
$string['scratchpadui_close_delimiter_descr'] = 'El delimitador de cierre a usar al insertar código de respuesta o del borrador en el wrapper. Reemplazará el valor predeterminado \'|}\'.';
$string['scratchpadui_help_text_descr'] = 'El texto de ayuda a mostrar.';
$string['scratchpadui_wrapper_src_descr'] = 'La ubicación del wrapper a usar por el botón Ejecutar: establecer en "globalextra" usará el texto en el campo extra global, "prototypeextra" usará el campo extra del prototipo.';
$string['scratchpadui_disable_scratchpad_descr'] = 'Deshabilitar el borrador, revirtiendo efectivamente a la UI Ace desde la perspectiva del estudiante.';
$string['scratchpadui_invert_prefix_descr'] = 'Invierte el significado de la serialización prefix_ans: "1" significa sin tildar -- y viceversa. Esto puede usarse para cambiar el estado predeterminado.';
$string['scratchpadui_escape_descr'] = 'Escapa (JSON con " eliminadas del inicio y el final) ANSWER_CODE y SCRATCHPAD_CODE antes de insertarlos en el wrapper. Útil al insertar código en una cadena. NOTA: las comillas simples \' NO se escapan.';
$string['scratchpadui_jobe_servers_descr'] = 'Una lista de servidores Jobe, uno de los cuales se seleccionará al azar como destino directo para las solicitudes AJAX, en lugar de ir a través de Moodle. EXPERIMENTAL y potencialmente inseguro.';
$string['scratchpadui_api_keys_descr'] = 'Una lista de claves API para usar con los jobe_servers (si se proporcionan). Si está vacía, no se usa ninguna clave API. EXPERIMENTAL y potencialmente inseguro.';

// Errores de la UI Scratchpad.
$string['scratchpad_ui_badrunwrappersrc'] = 'Se proporcionó una fuente de wrapper de ejecución inválida, por favor contactá al autor de la pregunta.';
$string['scratchpad_ui_bad_api_keys'] = 'Scratchpad-directo mal configurado. La longitud de la lista de claves API debe ser igual a la longitud de la lista de servidores Jobe.';
$string['scratchpad_ui_error'] = 'La solicitud XML HTTP falló. Error de red o CORS.';
$string['scratchpad_ui_invalidserialisation'] = 'Se proporcionó serialización JSON inválida; debe incluir el campo \"answer_code\".';
$string['scratchpad_ui_no_protocol'] = 'El nombre del servidor Jobe debe comenzar con http:// o https://.';
$string['scratchpad_ui_request_failed'] = 'La solicitud al servidor sandbox falló.';
$string['scratchpad_ui_templateloadfail'] = 'La plantilla de la UI Scratchpad no pudo cargarse, por favor recargá la página. Si esto persiste, por favor repórtalo.';

$string['tableui_num_rows_descr'] = 'El número (inicial) de filas en la tabla, excluyendo la fila de encabezado superior (si se dan encabezados). Requerido.';
$string['tableui_num_columns_descr'] = 'El número de columnas en la tabla, excluyendo la columna de etiquetas más a la izquierda (si se dan etiquetas). Requerido.';
$string['tableui_column_headers_descr'] = 'Una lista de cadenas para los encabezados de columna.';
$string['tableui_dynamic_rows_descr'] = 'Si es verdadero, se proporciona un botón "Agregar fila" para permitir a los usuarios agregar filas a la tabla.';
$string['tableui_row_labels_descr'] = 'Una lista de cadenas para las etiquetas de fila, es decir, los valores en la columna 0.';
$string['tableui_locked_cells_descr'] = 'Una lista de listas de 2 elementos que dan las coordenadas de origen 0 de las celdas que el usuario no puede modificar. Las coordenadas no incluyen una posible fila de encabezado o columna de etiquetas de fila.';
$string['tableui_column_width_percents_descr'] = 'Una lista de números de punto flotante que dan el porcentaje del ancho de tabla disponible para asignar a las columnas, incluyendo la columna de etiquetas de fila si está presente.';
$string['tableui_lines_per_cell_descr'] = 'El número de filas de texto en cada área de texto/celda';
$string['tableui_sync_interval_secs_descr'] = 'El intervalo de tiempo en segundos entre llamadas para sincronizar el contenido de la UI de vuelta a la respuesta de la pregunta. 0 para no sincronizar automáticamente.';

$string['table_ui_invalidjson'] = 'UI de tabla: serialización JSON inválida.';
$string['table_ui_invalidserialisation'] = 'UI de tabla: serialización inválida.';
$string['table_ui_missingparams'] = 'La UI de tabla necesita los parámetros num_columns y
num_rows.';
$string['template'] = 'Plantilla';
$string['template_changed'] = 'Se cambió la plantilla por-prueba - ¿deshabilitar el combinador? ["Cancelar" lo deja habilitado.]';
$string['templatecontrols'] = 'Controles de plantilla';
$string['templatecontrols_help'] = 'Marcar la casilla "Es combinador"
especifica que la plantilla es una plantilla combinadora, que combina (o intenta
combinar) la respuesta del estudiante más todos los casos de prueba en una sola ejecución. Si esta
casilla está marcada, también necesitarás definir el valor del campo test_splitter_re,
que es la expresión regular PHP usada para dividir la salida del
programa en un conjunto de ejecuciones de prueba individuales. Sin embargo, no necesitás
definir esto si también estás usando un calificador de plantilla, ya que en ese caso el
código de la plantilla es responsable de dividir la salida y calificarla.

Las plantillas combinadoras no reciben la variable Twig TEST. En su lugar, reciben
una variable TESTCASES, que es una lista de todas las pruebas en la
pregunta. El programa producido por la plantilla generalmente se supone que combina la
STUDENT_ANSWER y todos los TESTCASES en un único programa que, cuando se ejecuta,
produce los resultados de prueba de cada caso de prueba, separados por una cadena única.
La cadena separadora está definida por una expresión regular dada en el campo
\'test_splitter_re\' del formulario.';
$string['templateerror'] = 'ERROR DE PLANTILLA';
$string['templategrader'] = 'Calificador de plantilla';
$string['template_help'] = 'La plantilla define el(los) programa(s) que se ejecutan en el sandbox para una
respuesta de estudiante y prueba(s) dadas. Hay dos tipos de plantilla:

* una plantilla por-prueba, que define un programa a ejecutar para un único caso de prueba, y
* una plantilla "combinadora" que define un programa que combina todos los diferentes casos en un único programa.

La casilla "es_combinador" queda desmarcada para una plantilla por-prueba y se
marca para una plantilla combinadora. El resto de este panel de ayuda asume que
estás usando una plantilla por-prueba; consultá la documentación completa para el uso de
plantillas combinadoras.

La plantilla es procesada
por el motor de plantillas Twig en un contexto en el que STUDENT_ANSWER es la
respuesta del estudiante y TEST.testcode es el código para el caso de prueba actual. Estos valores
(y otros valores de caso de prueba como TEST.expected, TEST.stdin, TEST.mark)
pueden insertarse en la plantilla encerrándolos en dobles llaves, por ejemplo
<code>{{TEST.testcode}}</code>. Para uso dentro de cadenas literales, debe aplicarse una función de escape apropiada,
por ejemplo <code>{{STUDENT_ANSWER | e(\'py\')}}</code> es
adecuado para uso dentro de cadenas Python de triple-comilla-doble.
Otras funciones de escape son <code>e(\'c\')</code>, <code>e(\'java\')</code>,
<code>e(\'matlab\')</code>. El programa que genera Twig es luego compilado y ejecutado
con el lenguaje del tipo incorporado seleccionado y con stdin establecido
en TEST.stdin. La salida de ese programa se pasa luego al calificador seleccionado.';
$string['templateparams'] = 'Parámetros de plantilla';
$string['templateparamsevalpertry'] = 'Evaluar por estudiante';
$string['templateparamslang'] = 'Preprocesador';
$string['templateparamsusingsandbox'] = 'Los preprocesadores distintos de Twig usan
el servidor sandbox. Si también se establece "Evaluar por estudiante", cuando un estudiante
inicia un cuestionario, todas esas preguntas inician
una ejecución en el sandbox antes de que la pregunta pueda siquiera mostrarse. En un examen,
esto puede sobrecargar el servidor sandbox. ¡Caveat emptor!';
$string['templateparams_help'] = 'Si no está en blanco, el campo de parámetros de plantilla debe
evaluarse como un registro en formato JSON. En su forma más simple, el campo <i>es</i> solo un registro
JSON que define un conjunto de variables que se agregan al entorno para el motor de plantillas Twig
cuando expande la plantilla (y otros campos si está configurado Twig All).

Si se especifica un preprocesador en la sección de controles de parámetros de plantilla,
los parámetros de plantilla son procesados primero por el lenguaje especificado
para producir un registro JSON.

<b>Advertencia:</b> el uso de un preprocesador distinto de Twig puede tener implicaciones drásticas de rendimiento
si la casilla Evaluar-por-estudiante está
marcada, que debe estarlo si se usa para aleatorización o personalización de preguntas por estudiante.';
$string['testalltitle'] = 'Probar todas las preguntas en este contexto';
$string['testallincategory'] = 'Probar todas las preguntas en esta categoría';
$string['testcase'] = 'Caso de prueba {$a}';
$string['testcasecontrols'] = 'Propiedades de la prueba:';
$string['testcasecontrols_help'] = 'Si se marca "Usar como ejemplo", esta prueba se incluirá automáticamente en la
tabla de resultados "Por ejemplo:" de la pregunta.

El cuadro combinado "Visualización" determina cuándo se muestra este caso de prueba al estudiante
en la tabla de resultados.

Si se marca "Ocultar el resto si falla" y esta prueba falla, todas las pruebas posteriores se
ocultarán del estudiante, independientemente de la configuración del cuadro combinado "Visualización".

"Calificación" establece el valor de este caso de prueba; solo tiene sentido si esta no es una
pregunta de "todo o nada".

"Ordenamiento" puede usarse para cambiar el orden de los casos de prueba cuando se guarda la pregunta: los casos de prueba se ordenan por este campo.';
$string['testcases'] = 'Casos de prueba';
$string['testcode'] = 'Código de prueba';
$string['testcolhdr'] = 'Prueba';
$string['testingquestion'] = 'Probando pregunta {$a}';
$string['testsplitterre'] = 'Separador de pruebas (regex)';
$string['testcode_help'] = 'El código para la prueba, visto por la plantilla como {{TEST.testcode}}';
$string['testtype'] = 'Tipo de prueba de preverificación';
$string['testtype_help'] = 'Si la preverificación está habilitada y configurada en "Seleccionado", esta configuración controla si
la prueba se usa solo con una ejecución normal, solo con una ejecución de preverificación, o en ambas ejecuciones.
Si la preverificación está configurada en cualquier otro valor, esta configuración se
ignora.';
$string['testtype_normal'] = 'Solo verificación';
$string['testtype_precheck'] = 'Solo preverificación';
$string['testtype_both'] = 'Ambas';
$string['toobigfiles'] = 'Archivo(s) demasiado grande(s): {$a}';
$string['tooshort'] = 'La respuesta es demasiado corta para ser significativa y se ignoró sin penalidad';
$string['twigall'] = 'Twig en todo';
$string['twigcontrols'] = 'Controles de parámetros de plantilla';
$string['twigcontrols_help'] = 'Los parámetros de plantilla se referenciaban tradicionalmente durante la expansión de Twig en la forma
{{QUESTION.parameters.algun_param}}. Sin embargo, si la casilla Elevar Parámetros de Plantilla
está marcada, los parámetros se elevan al espacio de nombres global de Twig
y pueden referenciarse simplemente como {{algun_param}}.

La compatibilidad Ace/Scratchpad permite cambiar sin problemas entre las UIs Ace y
Scratchpad. Dejala marcada a menos que desees que Ace pueda editar una cadena JSON
con una clave "answer_code", que se tomaría como una serialización del Scratchpad.

Si se marca "Twig en todo", la expansión de macros Twig se aplica al
texto de la pregunta, la respuesta de muestra, el contenido previo de la respuesta, los parámetros de UI y todos los campos de los casos de prueba
usando los parámetros de plantilla como entorno.';
$string['twigerror'] = 'Error de Twig {$a}';
$string['twigerrorintest'] = 'Error de Twig al procesar esta prueba {$a}';
$string['type_header'] = 'Tipo de pregunta CodeRunner';
$string['typename'] = 'Tipo de pregunta';
$string['typerequired'] = 'Por favor seleccioná el tipo de pregunta (lenguaje, formato, etc.)';

$string['uichanged'] = 'Se cambió la UI. Guardá y recargá la página para ver y editar los parámetros de UI disponibles (si los hay).';
$string['uicontrols'] = 'Interfaces de entrada';
$string['uicontrols_help'] = 'Seleccioná los controladores de Interfaz de Usuario para la respuesta del estudiante y
la plantilla del autor de la pregunta.

El menú desplegable de Respuesta del Estudiante muestra una lista
de plugins disponibles. Para preguntas de codificación, generalmente se usa el editor Ace.
Un valor de "Ninguno" puede usarse para proporcionar solo un cuadro de texto sin formato.

El valor
"Grafo" proporciona al usuario una interfaz de dibujo de grafos simple para usar
con preguntas que piden al estudiante dibujar un grafo según alguna especificación; tales
preguntas generalmente tendrán un único caso de prueba, calificado con una plantilla
que analiza la representación serializada
del grafo e imprime un mensaje como "OK" si la respuesta es
correcta o un mensaje de error apropiado en caso contrario.

La interfaz de usuario "Tabla" muestra una tabla de áreas de texto para que el estudiante
las complete.

Las interfaces de usuario "Rellena huecos" y "Html" están documentadas en la
documentación principal de CodeRunner en https://github.com/trampgeek/moodle-qtype_coderunner.

Los estudiantes con visión reducida, o autores que deseen inspeccionar serializaciones,
pueden alternar el uso de todos los plugins de UI en la página actual escribiendo
Ctrl+Alt+M.';
$string['ui_fallback'] = 'Recurriendo al área de texto sin formato.';
$string['uiparametergroup'] = 'Parámetros de UI';
$string['uiparametergroup_help'] = 'Una cadena JSON que define cualquier valor de parámetro de Interfaz de Usuario
que sea requerido por el plugin de UI o que anule los valores predeterminados. Por ejemplo, para dibujar nodos más grandes cuando se usa GraphUI: \'{"noderadius": 30}\'';
$string['uiparameters'] = 'Parámetros de UI (JSON)';
$string['uiparametertablehead'] = 'La UI {$a->uiname} acepta los siguientes parámetros: ';
$string['uiparamname'] = 'Nombre';
$string['uiparamdesc'] = 'Descripción';
$string['uiparamdefault'] = 'Predeterminado';
$string['unauthorisedbulktest'] = 'No tenés acceso adecuado a ninguna pregunta CodeRunner';
$string['unauthoriseddbaccess'] = 'No estás autorizado/a para usar este script';
$string['unknownerror'] = 'Ocurrió un error inesperado. El sandbox puede estar caído. Intentá nuevamente en breve.';
$string['unknowncombinatorgraderfield'] = 'Nombre de campo desconocido ({$a->fieldname}) en la salida del calificador combinador';
$string['unknownuiplugin'] = 'Se solicitó información sobre un plugin desconocido ({$a->pluginname}).';
$string['unserializefailed'] = 'No se pudieron deserializar los resultados de prueba almacenados. ¿Quizás intentás recalificar?';
$string['useasexample'] = 'Usar como ejemplo';
$string['useace'] = 'La plantilla usa Ace';

$string['validateonsave'] = 'Validar al guardar';

$string['wrongnumberofformats'] = 'Número incorrecto de formatos de columna de resultados de prueba. Se esperaban {$a->expected}, se obtuvieron {$a->got}';
$string['wsallowedjobeservers'] = 'Servidores Jobe que un llamador puede solicitar';
$string['wsallowedjobeservers_desc'] = 'Solo se usa cuando el "Modo de servidor Jobe para servicios web" (arriba) está configurado como Flexible. Una
    entrada por línea, cada una de la forma <code>host[:puerto]</code> o <code>host[:puerto]|clave_api</code> (la parte de clave_api solo
    es necesaria si ese servidor Jobe la requiere). Un llamador del servicio web del sandbox puede solicitar uno de estos
    servidores por nombre; la clave_api correspondiente (si la hay) se usa automáticamente. Una solicitud de cualquier servidor no listado aquí es rechazada. Dejalo vacío para rechazar todas esas
    solicitudes.';
$string['wsbadjson'] = 'Los parámetros y los parámetros de archivo deben estar en blanco o ser un registro JSON válido';
$string['wscputimeexcess'] = 'El tiempo de CPU especificado excede el tiempo máximo de CPU establecido';
$string['wsdisabled'] = 'Servicio web del sandbox deshabilitado. Hablá con un administrador del sistema';
$string['wsjobeservermode'] = 'Modo de servidor Jobe para servicios web';
$string['wsjobeservermode_desc'] = 'Controla qué servidor(es) Jobe puede usar el servicio web del sandbox (usado para ejecutar código fuera de
    un envío normal de pregunta CodeRunner, por ejemplo, por un widget "¡Probalo!" o una página personalizada).';
$string['wsjobeservermode_standard'] = 'Estándar: usar siempre el(los) servidor(es) Jobe principal(es) configurado(s) arriba; cualquier servidor solicitado por el llamador se ignora';
$string['wsjobeservermode_forced'] = 'Forzado: usar siempre solo el(los) servidor(es) Jobe especificado(s) abajo; cualquier servidor solicitado por el llamador se ignora';
$string['wsjobeservermode_flexible'] = 'Flexible: usar el(los) servidor(es) Jobe principal(es) de arriba, a menos que el llamador solicite una de las alternativas específicas listadas abajo';
$string['wsjobeservernotallowed'] = 'El servidor Jobe solicitado no puede usarse: este servicio web no permite al llamador elegir un servidor Jobe, o el servidor solicitado no está en la lista permitida';
$string['wsloggingenable'] = 'Registrar el uso del servicio web del sandbox';
$string['wsloggingenable_desc'] = 'Si esta opción está marcada, cada ejecución de código a través del servicio web del sandbox se registrará. Esta opción debe estar habilitada si se quiere que funcione el límite de tasa de usuario.';
$string['wsmaxcputime'] = 'Tiempo máximo de CPU (seg)';
$string['wsmaxcputime_desc'] = 'Limita el tiempo máximo de CPU que puede usar un trabajo de servicio web, incluso si establece explícitamente el parámetro de sandbox de tiempo de CPU.';
$string['wsmaxhourlyrate'] = 'Tasa máxima de envíos por hora';
$string['wsmaxhourlyrate_desc'] = 'Si un usuario intenta superar esta tasa de envíos en cualquier hora dada, sus envíos serán rechazados. 0 para sin límite de tasa.';
$string['wsnoaccess'] = 'Solo los usuarios registrados que no son invitados pueden acceder a esta funcionalidad';
$string['wsnolanguage'] = 'El lenguaje "{$a}" no es conocido';
$string['wssubmissionrateexceeded'] = 'Superaste la tasa máxima de envíos "¡Probalo!" por hora. Solicitud rechazada.';

$string['xmlcoderunnerformaterror'] = 'Error de formato XML en la pregunta coderunner';
$string['enablegradecache'] = 'Habilitar lectura/escritura de pares trabajo,resultado del caché de calificación de CodeRunner.';
$string['coderunner_grading_cache'] = 'Almacena en caché los resultados de calificación para evitar ir a Jobe tan seguido.';
$string['cachedef_coderunner_grading_cache'] = 'Almacena en caché los resultados de calificación para evitar ir a Jobe tan seguido.';
$string['enablegradecache_desc'] = 'Experimental. Actualmente solo recomendado con un backend de almacenamiento de archivos pero debería funcionar con Redis.<br>El caché es un caché local de Moodle para almacenar resultados de calificación de preguntas. Principalmente para acelerar la recalificación usando resultados en caché para ejecuciones Jobe donde el mismo envío ya ha sido calificado. Actualmente los trabajos WS (por ejemplo, cajas de prueba y ejecuciones de Scratchpad) nunca se almacenarán en caché.<br>NOTAS: Si desactivás el caché de calificación, generalmente es bueno vaciar el caché de calificación de CodeRunner antes de volver a activarlo para tener un estado conocido del caché. También debería limpiarse el caché si se cambia el backend Jobe (por ejemplo, instalando una nueva versión de Python allí) ya que los resultados pueden diferir de lo que está en el caché.';
$string['backtobulktestindex'] = 'Volver a la página del índice de evaluación masiva.';
$string['retestfailedquestions'] = 'Volver a probar preguntas fallidas';
$string['cachepurgecheckingkeyxoftotalnum'] = 'Procesando clave {$a->x} de {$a->totalnumkeys} claves en total (para todos los cursos)';
$string['gradingcachedefinitionnotfound'] = 'Extraño... ¡no se puede encontrar la definición del caché de calificación de CodeRunner!';
$string['gradingcachefilestorenotfound'] = 'Extraño... ¡no se puede encontrar el almacenamiento de archivos del caché de calificación de CodeRunner!';
$string['purgingallkeysmessage'] = 'Purgando todas las claves del contexto, independientemente del Tiempo de Vida (TTL).';
$string['purgingoldkeysmessage'] = 'Purgando solo las claves antiguas del curso, según el Tiempo de Vida. TTL={$a->seconds} segundos (={$a->days} días)';

$string['purgeoldcachekeysbutton'] = 'Purgar solo claves ANTIGUAS';
$string['purgeallcachekeysbutton'] = 'Purgar TODAS las claves';
$string['cachepurgeindextitle'] = 'Índice de purga del caché de CodeRunner';
$string['cachepurgepagetitle'] = 'Purgando caché para {$a}';
$string['cachepurgeindexinfo'] = 'Purgar claves ANTIGUAS solo eliminará entradas de caché para ejecuciones de calificación que sean más antiguas que el Tiempo de Vida (TTL) del caché de CodeRunner establecido en el archivo .../coderunner/db/caches.php.<br>Purgar TODO eliminará todas las entradas de caché para el contexto dado.';
$string['currentttlinfo'] = 'El Tiempo de Vida del caché de calificación de CodeRunner está actualmente configurado en TTL = {$a->seconds} segundos (={$a->days} días)';
$string['noquestionstopurge'] = 'Ninguno de los contextos a los que tenés acceso tiene resultados en caché.';
$string['contextidnotacourseincachepurgerequest'] = 'No se purgó el caché de calificación ya que el context_id {$a} no es un curso.';
$string['purgeoldcacheentriestaskname'] = 'Purgar entradas antiguas del caché de archivos de CodeRunner - tarea';
$string['bulktestnumrunslabel'] = 'Número de ejecuciones por pregunta: ';
$string['bulktestnumrunsexplanation'] = 'Cuántas veces se probará cada pregunta incluida. Las repeticiones dependerán de la configuración <emph>Repetir solo aleatoriamente</emph>.';
$string['bulktestrandomseedlabel'] = 'Semilla aleatoria: ';
$string['bulktestrandomseedexplanation'] = 'Si se establece en un entero positivo, la semilla aleatoria de PHP se establece en este valor antes de ejecutar las pruebas para cada pregunta que tiene <emph>random</emph> en su nombre.<br>
Si no establecés la semilla aleatoria, cada vez que hagas una evaluación masiva obtendrás secuencias aleatorias de instancias de preguntas, lo que puede significar que el caché de calificación no sea tan útil y más preguntas deban ejecutarse realmente en el servidor Jobe.<br>
Para una semilla dada, la secuencia de instancias de preguntas aleatorias debería ser la misma. Establecer la semilla aleatoria te permite recrear una secuencia específica de instancias de preguntas aleatorias.';
$string['bulktestrepeatrandomonlylabel'] = 'Repetir solo aleatoriamente: ';
$string['bulktestrepeatrandomonlyexplanation'] = 'Limita las ejecuciones repetidas a preguntas con <emph>random</emph> en sus nombres.';
$string['bulktestclearcachefirstlabel'] = 'Limpiar primero el caché de calificación del curso: ';
$string['bulktestclearcachefirstexplanation'] = 'Esto limpiará todo el caché de calificación del curso que se está probando. ¡Tené cuidado ya que perderás todo el caché de calificación para todos los intentos de estudiantes en todas las preguntas del curso! Esta opción es útil cuando se están cambiando/actualizando los servidores Jobe, es decir, para asegurarse de que se generen nuevos resultados.';
$string['bulktestusecachelabel'] = 'Usar caché de calificación: ';
$string['bulktestusecacheexplanation'] = 'Si usar o no el caché de calificación de CodeRunner. Desactivarlo significa que las preguntas siempre se ejecutarán en el servidor Jobe. Al realizar múltiples ejecuciones, esta configuración ayudará a mostrar problemas con servidores Jobe individuales cuando se usa una lista de servidores o un proxy Jobe que distribuye carga a múltiples Jobes. Por defecto: verdadero';
$string['bulktestallcachenotclearedmessage'] = '<b>Nota:</b> El caché de calificación no se limpió -- hacelo desde admin-plugins-caché si realmente querés limpiar el caché para todos los cursos.';
$string['errorprocessingqbanksforcourse'] = 'Error al procesar los bancos de preguntas para {$a}.';
$string['exceptionwas'] = 'La excepción fue: {$a}.';
