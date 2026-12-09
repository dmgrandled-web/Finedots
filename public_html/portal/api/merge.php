<?php
/* Field-level write authorisation.

   The browser sends a whole employee document. We never trust it. Instead we take
   the copy already in the database and apply only the parts this role is allowed to
   change, with per-record guards on top. Anything else is silently kept as it was
   and reported back so the client can say so. */

function arrById($list, $key){
  $out = [];
  foreach((array)$list as $x){ if(isset($x[$key])) $out[(string)$x[$key]] = $x; }
  return $out;
}
function weekKey($x){ return ($x['month'] ?? '') . ':' . ($x['week'] ?? ''); }

function mergeEmployeeDoc($existing, $incoming, $s, &$rejected){
  $role = $s['role'];
  $rejected = [];

  if($role === 'admin'){
    // Admin owns the whole record, but statuses still have to be internally sane.
    return $incoming;
  }

  $out = $existing;                       // start from the trusted copy
  $isSelf = ($s['role'] === 'employee' && $s['ref_id'] === ($existing['id'] ?? null));

  /* ---------------- manager ---------------- */
  if($role === 'manager'){
    $mid = $s['ref_id'];

    // Weekly scores: may file or amend, never approve.
    $old = [];
    foreach((array)($existing['weeklyScores'] ?? []) as $w) $old[weekKey($w)] = $w;
    $new = [];
    foreach((array)($incoming['weeklyScores'] ?? []) as $w){
      $k = weekKey($w);
      $prev = $old[$k] ?? null;
      if($prev && ($prev['status'] ?? '') === 'Approved'){ $new[$k] = $prev; continue; } // locked
      if(($w['status'] ?? '') === 'Approved'){ $w['status'] = 'Pending'; $rejected[] = "weekly $k: only HR can approve"; }
      $w['submittedBy'] = $prev['submittedBy'] ?? $mid;
      $w['reviewedBy']  = $prev['reviewedBy'] ?? '';
      $w['reviewedOn']  = $prev['reviewedOn'] ?? '';
      $w['reviewNote']  = $prev['reviewNote'] ?? '';
      $new[$k] = $w;
    }
    foreach($old as $k=>$w){ if(!isset($new[$k])) $new[$k] = $w; }   // never delete
    $out['weeklyScores'] = array_values($new);

    // Attendance: same rule.
    $old = arrById($existing['attendance'] ?? [], 'month');
    $new = [];
    foreach((array)($incoming['attendance'] ?? []) as $a){
      $k = $a['month'] ?? ''; if(!$k) continue;
      $prev = $old[$k] ?? null;
      if($prev && ($prev['status'] ?? '') === 'Approved'){ $new[$k] = $prev; continue; }
      if(($a['status'] ?? '') === 'Approved'){ $a['status'] = 'Pending'; $rejected[] = "attendance $k: only HR can approve"; }
      $a['submittedBy'] = $prev['submittedBy'] ?? $mid;
      $a['reviewedBy']  = $prev['reviewedBy'] ?? '';
      $new[$k] = $a;
    }
    foreach($old as $k=>$a){ if(!isset($new[$k])) $new[$k] = $a; }
    $out['attendance'] = array_values($new);

    // EODs and tasks: managers own these outright for their team.
    $out['eods']  = array_values((array)($incoming['eods']  ?? $existing['eods']  ?? []));
    $out['tasks'] = array_values((array)($incoming['tasks'] ?? $existing['tasks'] ?? []));

    // Incentives: may propose only. Existing ones are untouchable.
    $old = arrById($existing['incentives'] ?? [], 'iid');
    $new = [];
    foreach((array)($incoming['incentives'] ?? []) as $x){
      $id = $x['iid'] ?? '';
      if(isset($old[$id])){ $new[$id] = $old[$id]; continue; }      // no edits to existing
      if(($x['status'] ?? '') !== 'Pending'){
        $x['status'] = 'Pending';
        $rejected[] = 'incentive: managers propose, HR publishes';
      }
      $x['addedBy'] = $mid; $x['publishedBy'] = ''; $x['publishedOn'] = '';
      $new[$id] = $x;
    }
    foreach($old as $id=>$x){ if(!isset($new[$id])) $new[$id] = $x; }
    $out['incentives'] = array_values($new);

    foreach(['basic','hra','conveyance','medical','special','otherAllow','varBase','ctc','pt','tds',
             'otherDed','dayRate','statutory','pfCeiling','email','mobile','incEnabled','reimbEnabled'] as $f){
      if(array_key_exists($f, $incoming) && ($incoming[$f] ?? null) != ($existing[$f] ?? null)){
        $rejected[] = "$f: salary and access fields are HR-only";
      }
    }
    return $out;
  }

  /* ---------------- employee (own record only) ---------------- */
  if($isSelf){
    // EODs: may file or amend their own, but not one a manager has already amended,
    // and not a day that has closed.
    $old = arrById($existing['eods'] ?? [], 'date');
    $new = [];
    $today = date('Y-m-d');
    foreach((array)($incoming['eods'] ?? []) as $r){
      $d = $r['date'] ?? ''; if(!$d) continue;
      $prev = $old[$d] ?? null;
      if($prev && !empty($prev['editedBy'])){ $new[$d] = $prev; $rejected[] = "EOD $d: amended by your manager"; continue; }
      if($prev && $d < $today){ $new[$d] = $prev; $rejected[] = "EOD $d: that day is closed"; continue; }
      // the employee cannot decide whether their own filing was late
      if($prev){ $r['late'] = $prev['late']; $r['submittedAt'] = $prev['submittedAt']; $r['filedBy'] = $prev['filedBy']; }
      else {
        $r['filedBy'] = 'self';
        $r['submittedAt'] = date('Y-m-d H:i');
        $r['late'] = ($d !== $today) || (date('H:i') > (defined('EOD_CUTOFF') ? EOD_CUTOFF : '23:00'));
      }
      unset($r['editedBy'], $r['editedAt'], $r['editNote']);
      if($prev){ foreach(['editedBy','editedAt','editNote'] as $k) if(isset($prev[$k])) $r[$k] = $prev[$k]; }
      $new[$d] = $r;
    }
    foreach($old as $d=>$r){ if(!isset($new[$d])) $new[$d] = $r; }
    $out['eods'] = array_values($new);

    // Tasks: status and remark only.
    $old = arrById($existing['tasks'] ?? [], 'tid');
    $inc = arrById($incoming['tasks'] ?? [], 'tid');
    $new = [];
    foreach($old as $tid=>$t){
      if(isset($inc[$tid])){
        $t['status']    = $inc[$tid]['status'] ?? $t['status'];
        $t['empRemark'] = $inc[$tid]['empRemark'] ?? ($t['empRemark'] ?? '');
        $t['updatedOn'] = date('Y-m-d');
        if(($t['verify'] ?? '') === 'Reopened' && $t['status'] === 'Completed') $t['verify'] = 'Pending';
      }
      $new[$tid] = $t;
    }
    foreach($inc as $tid=>$t){ if(!isset($old[$tid])) $rejected[] = 'task: only your manager can assign work'; }
    $out['tasks'] = array_values($new);

    // Leave, support and reimbursement: may add, never decide.
    foreach([['leaveRequests', null], ['supportTickets', null], ['reimbursements','rid']] as [$coll, $key]){
      $prevList = (array)($existing[$coll] ?? []);
      $incList  = (array)($incoming[$coll] ?? []);
      $kept = $prevList;
      if(count($incList) > count($prevList)){
        for($i = count($prevList); $i < count($incList); $i++){
          $item = $incList[$i];
          if($coll === 'reimbursements'){
            $item['status'] = 'Pending'; $item['submittedBy'] = 'self';
            $item['reviewedBy'] = ''; $item['reviewedOn'] = ''; $item['reviewNote'] = ''; $item['payMonth'] = '';
          } elseif($coll === 'leaveRequests'){ $item['status'] = 'Pending'; }
          else { $item['status'] = 'Open'; }
          $item['submittedOn'] = date('Y-m-d');
          $kept[] = $item;
        }
      }
      $out[$coll] = $kept;
    }
    foreach(['basic','hra','varBase','dayRate','scores','weeklyScores','attendance','incentives','payslips','statutory','email'] as $f){
      if(array_key_exists($f, $incoming) && json_encode($incoming[$f] ?? null) !== json_encode($existing[$f] ?? null)){
        $rejected[] = "$f: read-only for employees";
      }
    }
    return $out;
  }

  $rejected[] = 'You may not edit this record.';
  return $existing;
}

/* Settings each role may write. */
function maySettingKey($s, $key){
  if($s['role'] === 'admin') return true;
  if($s['role'] === 'manager') return $key === 'companyData';   // notices only, filtered below
  return false;
}

/* A manager may only add or remove their own team notices. */
function mergeCompanyData($existing, $incoming, $s){
  if($s['role'] === 'admin') return $incoming;
  $mid = $s['ref_id'];
  $out = $existing;
  $mine = [];
  foreach((array)($incoming['notices'] ?? []) as $n){
    if(($n['postedBy'] ?? '') !== $mid) continue;
    $n['audience'] = 'team'; $n['mid'] = $mid; $n['postedBy'] = $mid;
    $mine[] = $n;
  }
  $others = [];
  foreach((array)($existing['notices'] ?? []) as $n){
    if(($n['postedBy'] ?? '') !== $mid) $others[] = $n;
  }
  $out['notices'] = array_merge($others, $mine);
  $out['holidays'] = $existing['holidays'] ?? [];   // HR owns the calendar
  return $out;
}
