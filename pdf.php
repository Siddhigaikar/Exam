<?php
include 'db.php';
require 'vendor/autoload.php';
$result=$conn->query("select * from emp");
$pdf= new TCPDF();
$pdf-> AddPage();
$pdf->SetFont('Times','',12);
$pdf->Cell(0,10,'EmployeesDetails',0,1,'C');
$html='<table>
<tr>
<td>ID</td>
<td>User</td>
<td>Email</td>
<td>Password</td>
</tr>';
while($row = $result->fetch_assoc()){
    $html .= '<tr>
    <td>'.$row['id'].'</td>
    <td>'.$row['user'].'</td>
    <td>'.$row['email'].'</td>
    <td>'.$row['password'].'</td>
    </tr>';
}
$html .= '</table>';
$pdf->writeHTML($html,true,false,true,false,'');
$pdf->Output('employess.pdf','D');
    

