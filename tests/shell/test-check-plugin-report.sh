#!/usr/bin/env sh
set -u

root=$(CDPATH='' cd -- "$(dirname "$0")/../.." && pwd)
script="$root/scripts/check-plugin-report.php"
temp=$(mktemp -d)
trap 'chmod -R u+rwX "$temp" 2>/dev/null; rm -rf "$temp"' EXIT
failures=0

check_path() {
	name=$1
	expected=$2
	status=$3
	report=$4
	php "$script" "$status" "$report" > "$temp/out" 2>&1
	actual=$?
	if [ "$actual" -ne "$expected" ]; then
		echo "FALLO: $name: se esperaba $expected y salió $actual"
		sed 's/^/    /' "$temp/out"
		failures=$((failures + 1))
	else
		echo "ok: $name"
	fi
}

check_text() {
	printf '%s\n' "$4" > "$temp/report"
	check_path "$1" "$2" "$3" "$temp/report"
}

ctrf() {
	echo "{\"reportFormat\":\"CTRF\",\"specVersion\":\"1.0.0\",\"timestamp\":\"2026-01-01T00:00:00+00:00\",\"generatedBy\":\"plugin-check\",\"results\":{\"tool\":{\"name\":\"plugin-check\"},\"summary\":{\"tests\":$1,\"passed\":0,\"failed\":$1,\"skipped\":0,\"pending\":0,\"other\":0,\"start\":1,\"stop\":2},\"tests\":[${2:-}]}}"
}

WARNING='{"name":"code (a.php:3:7)","status":"failed","duration":0,"message":"algo que revisar","line":3,"rawStatus":"WARNING","filePath":"a.php","type":"static-analysis"}'
ERROR='{"name":"otro (a.php:4:7)","status":"failed","duration":0,"message":"algo prohibido","line":4,"rawStatus":"ERROR","filePath":"a.php","type":"static-analysis"}'

check_text "línea de éxito" 0 0 "Success: Checks complete. No errors found."
check_text "línea de éxito con otro idioma detrás" 0 0 "Success: Comprobación terminada sin errores."
check_text "línea de éxito con color" 0 0 "$(printf '\033[32m')Success: Checks complete.$(printf '\033[0m')"
check_text "un aviso" 1 0 "$(ctrf 1 "$WARNING")"
check_text "un error" 1 0 "$(ctrf 1 "$ERROR")"
check_text "texto arbitrario" 2 0 "unexpected output"
check_text "éxito sin dos puntos" 2 0 "Success"
check_text "texto de varias líneas" 2 0 "$(printf 'una línea\notra línea')"
check_text "wp-env no arranca" 1 1 "$(ctrf 0)"
check_text "estado que no es un número" 1 "x" "$(ctrf 0)"
check_text "informe vacío" 2 0 ""
check_text "informe con solo espacios" 2 0 "$(printf '  \n\t\n')"
check_text "JSON truncado" 2 0 '{"results":'
check_text "JSON que no es CTRF" 2 0 '[]'
check_text "contador con un tipo que no es entero" 2 0 "$(ctrf 1 "$WARNING" | sed 's/"tests":1/"tests":"1"/')"
check_text "resumen que no cuadra con los hallazgos" 2 0 "$(ctrf 3)"
check_text "resumen con pasados" 2 0 "$(ctrf 1 "$WARNING" | sed 's/"passed":0/"passed":1/')"
check_text "resumen con el final antes del principio" 2 0 "$(ctrf 1 "$WARNING" | sed 's/"start":1,"stop":2/"start":3,"stop":2/')"
check_text "hallazgo sin fichero" 2 0 "$(ctrf 1 "$(echo "$WARNING" | sed 's/"filePath":"a.php",//')")"
check_text "severidad desconocida" 2 0 "$(ctrf 1 "$(echo "$WARNING" | sed 's/"rawStatus":"WARNING"/"rawStatus":"NOTICE"/')")"

check_text "éxito sin mensaje" 2 0 "Success: "
check_text "retorno de carro incrustado" 2 0 "$(printf 'Success: OK\rERROR')"
check_text "éxito con una segunda línea" 2 0 "$(printf 'Success: OK\nERROR')"
check_text "UTF-8 inválido" 2 0 "$(printf 'Success: \377')"
check_text "CTRF vacío" 2 0 "$(ctrf 0)"
check_text "hallazgos como objeto" 2 0 "$(ctrf 1 "$WARNING" | sed 's/"tests":\[/"tests":{"0":/;s/]/}/')"

check_path "informe que falta" 1 0 "$temp/no-existe"
mkdir -p "$temp/directorio"
check_path "informe que es un directorio" 1 0 "$temp/directorio"

printf '%s\n' "$(ctrf 0)" > "$temp/sin-permiso"
chmod 000 "$temp/sin-permiso"
if [ -r "$temp/sin-permiso" ]; then
	echo "omitido: report sin permiso de lectura (se ejecuta como root)"
else
	check_path "informe sin permiso de lectura" 1 0 "$temp/sin-permiso"
fi

printf 'basura \000 sin avisos' > "$temp/binario"
check_path "informe binario" 2 0 "$temp/binario"

printf '%s\n' "$(ctrf 2 "$WARNING,$ERROR")" > "$temp/report"
php "$script" 0 "$temp/report" > "$temp/out" 2>&1
if grep -q '1 error(es) y 1 aviso(s)' "$temp/out"; then
	echo "ok: cuenta el error y el aviso"
else
	echo "FALLO: el mensaje no cuenta el error y el aviso"
	sed 's/^/    /' "$temp/out"
	failures=$((failures + 1))
fi

[ "$failures" -eq 0 ] || { echo "$failures caso(s) fallido(s)."; exit 1; }
echo "El veredicto de Plugin Check se comporta como se espera."
