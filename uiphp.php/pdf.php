<?php

include 'db.php';

require 'vendor/autoload.php';

$result = $conn->query("select * from books");

$pdf = new TCPDF();

$pdf->AddPage();

$pdf->SetFont('Times','',12);

$pdf->Cell(0,10,'Books Report',0,1,'C');

$html='
<table border="1" cellpadding="5">

<tr style="background-color:#cccccc;">

<th><b>Book ID</b></th>
<th><b>Title</b></th>
<th><b>Author</b></th>
<th><b>Genre</b></th>
<th><b>Copies</b></th>

</tr>
';

while($row = $result->fetch_assoc()){

$html .= '

<tr>

<td>'.$row['book_id'].'</td>

<td>'.$row['title'].'</td>

<td>'.$row['author'].'</td>

<td>'.$row['genre'].'</td>

<td>'.$row['copies'].'</td>

</tr>

';

}

$html .= '</table>';

$pdf->writeHTML($html,true,false,true,false,'');

$pdf->Output('books_report.pdf','D');

?>