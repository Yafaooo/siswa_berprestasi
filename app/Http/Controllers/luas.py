program hitung_lingkaran:

uses

crt;

type

warna (merah, kuning, biru);

const

PI=3.14:

var

jari2:integer;

function luas_lingkaran:real;

begin

jari2:=7;

luas_lingkaran:=PI*jari2*jari2;

end;

procedure kel_lingkaran (jari2:integer);

begin

jari2:=7;

write('Keliling Lingkaran = ');

writeln (PI*(jari2+jari2):4:2, cm');

end;

begin

clrscr;

writeln('==PROGRAM MENGHITUNG LUAS

LINGKARAN==');

write

ln('==--

---==');

writeln('Diketahui: jari-jari lingkaran =

'jari2,'7cm');

writeln('Luas Lingkaran = ',luas_

1 ingkaran:4:2, 'cm');

kel_lingkaran (jari2);

readln;

end.