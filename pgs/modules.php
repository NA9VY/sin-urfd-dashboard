<h4 style="margin-top:25px; color:#00b0f0;">🔄 Active Modules List</h4>

<table class="table table-bordered table-hover">
 <tr>
   <th width="80" rowspan="2">Module</th>
   <th width="130" rowspan="2">Name</th>
   <th width="65" rowspan="2">Users</th>
   <th colspan="2">DPlus</th>
   <th colspan="2">DExtra</th>
   <th colspan="2">DCS</th>
   <th width="65" rowspan="2">DMR</th>
   <th width="65" rowspan="2">YSF<br />DG-ID</th>
 </tr>
 <tr>
   <th width="100">URCALL</th>
   <th width="100">DTMF</th>
   <th width="100">URCALL</th>
   <th width="100">DTMF</th>
   <th width="100">URCALL</th>
   <th width="100">DTMF</th>
 </tr>
<?php
$ReflectorNumber = substr($Reflector->GetReflectorName(), 3, 3);
$NumberOfModules = isset($PageOptions['NumberOfModules']) ? min(max($PageOptions['NumberOfModules'],0),3) : 3;
$odd = "";
for ($i = 1; $i <= $NumberOfModules; $i++) {
   $module = chr(ord('A')+($i-1));
   if ($odd == "#FFFFFF") { $odd = "#F1FAFA"; } else { $odd = "#FFFFFF"; }
   echo '
 <tr height="30" bgcolor="'.$odd.'" onMouseOver="this.bgColor=\'#FFFFCA\';" onMouseOut="this.bgColor=\''.$odd.'\';">
   <td align="center">'. $module .'</td>
   <td align="center">'. (empty($PageOptions['ModuleNames'][$module]) ? '-' : $PageOptions['ModuleNames'][$module]) .'</td>
   <td align="center">'. count($Reflector->GetNodesInModulesByID($module)) .'</td>
   <td align="center">'. 'REF' . $ReflectorNumber . $module . 'L' .'</td>
   <td align="center">'. (is_numeric($ReflectorNumber) ? '*' . sprintf('%01d',$ReflectorNumber) . (($i<=4)?$module:sprintf('%02d',$i)) : '-') .'</td>
   <td align="center">'. 'XRF' . $ReflectorNumber . $module . 'L' .'</td>
   <td align="center">'. (is_numeric($ReflectorNumber) ? 'B' . sprintf('%01d',$ReflectorNumber) . (($i<=4)?$module:sprintf('%02d',$i)) : '-') .'</td>
   <td align="center">'. 'DCS' . $ReflectorNumber . $module . 'L' .'</td>
   <td align="center">'. (is_numeric($ReflectorNumber) ? 'D' . sprintf('%01d',$ReflectorNumber) . (($i<=4)?$module:sprintf('%02d',$i)) : '-') .'</td>
   <td align="center">'. (4000+$i) .'</td>
   <td align="center">'. (9+$i) .'</td>
 </tr>';
}
?>
</table>

<!-- ==================== RECENT YSF MODULE CHANGES ==================== -->
<h4 style="margin-top:25px; color:#00b0f0;">🔄 Recent YSF Module Changes</h4>

<?php
$changeLogFile = '/var/log/urfd-module-changes.log';

if (file_exists($changeLogFile)) {
    $logs = file($changeLogFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $recentLogs = array_slice(array_reverse($logs), 0, 30);
    
    if (empty($recentLogs)) {
        echo '<p style="color:#888;">No recent YSF module changes logged yet.</p>';
    } else {
        echo '<div class="table-responsive">';
        echo '<table class="table table-dark table-hover align-middle">';
        echo '<thead><tr>
                <th>Time</th>
                <th>Repeater/Hotspot</th>
                <th>Triggered By</th>
                <th>From</th>
                <th>To</th>
              </tr></thead>';
        echo '<tbody>';
        
        $block = '';
        foreach ($recentLogs as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            $block .= $line . "\n";
            
            if (strpos($line, '════════════════') !== false && strpos($block, 'REPEATER/HOTSPOT') !== false) {
                preg_match('/(\w{3}, \w{3} \d{2}, \d{4}, .*?[AP]M)/', $block, $time);
                preg_match('/REPEATER\/HOTSPOT\s*:\s*(.+?)(?=\n|$)/i', $block, $rep);
                preg_match('/TRIGGERED BY\s*:\s*(.+?)(?=\n|$)/i', $block, $user);
                preg_match('/CHANGED FROM\s*:\s*Module\s*(.+?)(?=\n|$)/i', $block, $from);
                preg_match('/CHANGED TO\s*:\s*Module\s*(.+?)(?=\n|$)/i', $block, $to);
                
                echo '<tr>';
                echo '<td><small>' . htmlspecialchars(trim($time[1] ?? '')) . '</small></td>';
                echo '<td><strong>' . htmlspecialchars(trim($rep[1] ?? 'Unknown')) . '</strong></td>';
                echo '<td>' . htmlspecialchars(trim($user[1] ?? 'Unknown')) . '</td>';
                echo '<td>Module ' . htmlspecialchars(trim($from[1] ?? '?')) . '</td>';
                echo '<td>Module ' . htmlspecialchars(trim($to[1] ?? '?')) . '</td>';
                echo '</tr>';
                
                $block = '';
            }
        }
        echo '</tbody></table></div>';
    }
} else {
    echo '<p style="color:#888;">No YSF module change log found yet.</p>';
}
?>

<br>
<h4 style="margin-top:25px; color:#00b0f0;">🔄 What are Modules?</h4>
<p>Modules are like separate chat rooms on the reflector. They allow different groups to have conversations without interfering with each other.</p>

<p>The main calling area is usually <strong>Module A</strong>.

<p>Reflector operators can assign names or topics to modules (e.g., "POTA", "AMSAT", "Chat Room B", etc.).</p>

<p><strong>How to change modules:</strong><br>
• <strong>YSF</strong>: Transmit on the desired DGID<br>
• <strong>DMR</strong>: Private call to the module's talkgroup, then switch back to group call<br>
• <strong>D-Star</strong>: Use the module's assigned URCALL</p>
