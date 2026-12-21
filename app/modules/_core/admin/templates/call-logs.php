<?php
/**
 * 后台通话记录页面
 */
$logsFile = ROOT_DIR . '/data/call_logs.json';
$logs = [];
if (file_exists($logsFile)) {
    $raw = file_get_contents($logsFile);
    $logs = json_decode($raw, true) ?: [];
}
$logs = array_reverse($logs);

$eventLabels = ['call_request'=>'呼入','call_accept'=>'接听','call_reject'=>'拒绝','call_end'=>'结束'];
$eventIcons = ['call_request'=>'phone-incoming','call_accept'=>'phone','call_reject'=>'phone-off','call_end'=>'phone-off'];
$eventColors = ['call_request'=>'#3b82f6','call_accept'=>'#10b981','call_reject'=>'#ef4444','call_end'=>'#6b7280'];
$typeLabels = ['audio'=>'语音','video'=>'视频'];

function fmtTime($iso) {
    if(!$iso)return'--';$ts=strtotime($iso);$diff=time()-$ts;
    if($diff<60)return'刚刚';if($diff<3600)return floor($diff/60).'分钟前';
    if($diff<86400)return floor($diff/3600).'小时前';return date('m-d H:i',$ts);
}
function fmtDuration($start,$end) {
    if(!$start||!$end)return'--';$s=strtotime($start);$e=strtotime($end);$sec=$e-$s;
    if($sec<0)return'--';if($sec<60)return $sec.'秒';
    $m=floor($sec/60);$s=$sec%60;return $m.'分'.($s>0?$s.'秒':'');
}
?>
<style>
.call-logs-page{max-width:960px;margin:0 auto;padding:24px 20px;font-family:var(--qc-font-sans,-apple-system,BlinkMacSystemFont,sans-serif);color:var(--qc-foreground,#1e293b);background:var(--qc-background,#f8fafc);min-height:100vh}
.call-logs-page h1{font-size:22px;font-weight:600;margin:0 0 6px}
.call-logs-page .subtitle{font-size:13px;color:var(--qc-muted-foreground,#94a3b8);margin:0 0 24px}
.call-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
.call-stat-card{background:var(--qc-card,#fff);border:1px solid var(--qc-border,#e2e8f0);border-radius:10px;padding:16px;text-align:center}
.call-stat-card .stat-num{font-size:28px;font-weight:700;color:var(--qc-foreground);line-height:1.2}
.call-stat-card .stat-label{font-size:12px;color:var(--qc-muted-foreground,#94a3b8);margin-top:4px;letter-spacing:.04em}
.call-empty{text-align:center;padding:60px 20px;color:var(--qc-muted-foreground,#94a3b8)}
.call-empty svg{width:48px;height:48px;margin-bottom:12px;opacity:.4}
.call-empty p{font-size:14px;margin:0}
.call-list{display:flex;flex-direction:column;gap:8px}
.call-item{display:flex;align-items:center;gap:14px;padding:14px 16px;background:var(--qc-card,#fff);border:1px solid var(--qc-border,#e2e8f0);border-radius:10px;transition:border-color .16s,box-shadow .16s;cursor:default}
.call-item:hover{border-color:var(--qc-primary,#6366f1);box-shadow:0 2px 12px -4px rgba(99,102,241,.12)}
.call-event-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.call-event-icon svg{width:18px;height:18px;stroke:white}
.call-body{flex:1;min-width:0}
.call-body .call-visitor{font-size:14px;font-weight:500;color:var(--qc-foreground);margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.call-body .call-meta{font-size:12px;color:var(--qc-muted-foreground,#94a3b8);display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.call-meta .dot{width:3px;height:3px;border-radius:50%;background:var(--qc-muted-foreground,#94a3b8);opacity:.5}
.call-right{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0}
.call-badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:500;white-space:nowrap}
.badge-audio{background:#dbeafe;color:#1d4ed8}
.badge-video{background:#fce7f3;color:#be185d}
.badge-duration{font-size:12px;color:var(--qc-muted-foreground,#94a3b8);font-variant-numeric:tabular-nums}
@media(max-width:640px){.call-logs-page{padding:16px 12px}.call-stats{grid-template-columns:repeat(2,1fr);gap:8px}.call-item{padding:12px;gap:10px}.call-right{display:none}}
</style>

<div class="call-logs-page">
<h1>通话记录</h1>
<p class="subtitle">Call Logs · 最近 1000 条通话事件</p>

<?php if(empty($logs)): ?>
<div class="call-empty">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
<p>暂无通话记录</p>
</div>
<?php else: $tc=$ac=$rc=$td=0;foreach($logs as $l){if($l['event']==='call_request')$tc++;if($l['event']==='call_accept')$ac++;if($l['event']==='call_reject')$rc++;if($l['event']==='call_end'&&!empty($l['started_at'])&&!empty($l['ended_at']))$td+=max(0,strtotime($l['ended_at'])-strtotime($l['started_at']));}?>
<div class="call-stats">
<div class="call-stat-card"><div class="stat-num"><?=$tc?></div><div class="stat-label">总呼入</div></div>
<div class="call-stat-card"><div class="stat-num"><?=$ac?></div><div class="stat-label">已接听</div></div>
<div class="call-stat-card"><div class="stat-num"><?=$rc?></div><div class="stat-label">未接听</div></div>
<div class="call-stat-card"><div class="stat-num"><?=$td>0?floor($td/60).'分':'--'?></div><div class="stat-label">总通话时长</div></div>
</div>
<div class="call-list">
<?php foreach($logs as $l):$e=$l['event']??'';$lb=$eventLabels[$e]??$e;$ic=$eventIcons[$e]??'phone';$cl=$eventColors[$e]??'#6b7280';$vn=$l['visitor_name']??'匿名访客';$ct=$l['call_type']??'audio';$tl=$typeLabels[$ct]??'语音';$tm=$l['started_at']??$l['accepted_at']??$l['ended_at']??'';$dr=fmtDuration($l['started_at']??'',$l['ended_at']??'');?>
<div class="call-item">
<div class="call-event-icon" style="background:<?=$cl?>">
<?php if($ic==='phone-incoming'): ?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 2 22 8 16 14"/><line x1="22" y1="8" x2="10" y2="8"/><path d="M10 21H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"/></svg>
<?php elseif($ic==='phone'): ?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
<?php else: ?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.42 19.42 0 0 1-3.33-2.67m-2.67-3.34a19.79 19.79 0 0 1-3.07-8.63A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91"/><line x1="23" y1="1" x2="1" y2="23"/></svg>
<?php endif; ?>
</div>
<div class="call-body">
<div class="call-visitor"><?=htmlspecialchars($vn)?></div>
<div class="call-meta"><span><?=$lb?></span><span class="dot"></span><span><?=$tl?></span><span class="dot"></span><span><?=fmtTime($tm)?></span></div>
</div>
<div class="call-right">
<span class="call-badge badge-<?=$ct?>"><?=$tl?></span>
<?php if($e==='call_end'&&$dr!=='--'): ?><span class="badge-duration"><?=$dr?></span><?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>