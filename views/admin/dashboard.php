
<?php
require_once 'Models/IncidentModel.php';

$database = new Database();
$db = $database->getConnection();

$incidentModel = new IncidentModel($db);

$thang_hien_tai = (int)date('m'); 
$nam_hien_tai = (int)date('Y');
// 3. Lấy dữ liệu (Lúc này $incidentModel đã tồn tại)
$chi_phi_sua_chua_thang_nay = $incidentModel->getTongChiPhiSuaChua($thang_hien_tai, $nam_hien_tai);

$tong_phong     = (int)($thong_ke_phong['tong_phong']    ?? 0);
$phong_trong    = (int)($thong_ke_phong['phong_trong']   ?? 0);
$phong_da_thue  = (int)($thong_ke_phong['phong_da_thue'] ?? 0);
$phong_bao_tri  = (int)($thong_ke_phong['phong_bao_tri'] ?? 0);
$ty_le_lap_day  = $tong_phong > 0 ? round(($phong_da_thue / $tong_phong) * 100, 1) : 0;

$chart_labels = []; $chart_data = [];
$map_doanh_thu = [];
foreach ($doanh_thu_6_thang as $row) {
    $key = $row['nam'] . '-' . str_pad($row['thang'], 2, '0', STR_PAD_LEFT);
    $map_doanh_thu[$key] = (float)$row['tong'];
}
for ($i = 5; $i >= 0; $i--) {
    $ts = mktime(0, 0, 0, $thang_hien_tai - $i, 1, $nam_hien_tai);
    $key = date('Y-m', $ts);
    $chart_labels[] = 'T' . (int)date('m', $ts) . '/' . date('Y', $ts);
    $chart_data[]   = $map_doanh_thu[$key] ?? 0;
}
$chart_labels_json = json_encode($chart_labels, JSON_UNESCAPED_UNICODE);
$chart_data_json   = json_encode($chart_data);
$donut_data        = json_encode([$phong_da_thue, $phong_trong, $phong_bao_tri]);
$donut_labels      = json_encode(['Đang thuê', 'Trống', 'Bảo trì'], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tổng quan – iROOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{background:#f4f7f6;font-size:14px;margin:0;padding:0}
        .sidebar{width:240px;height:100vh;background:#2c3e50;position:fixed;top:0;left:0;color:#fff;z-index:1000;overflow-y:auto}
        .sidebar .nav-link{color:#bdc3c7;padding:12px 20px;border-bottom:1px solid #34495e;display:block;text-decoration:none}
        .sidebar .nav-link:hover,.sidebar .nav-link.active{background:#3498db;color:#fff}
        .main-content{margin-left:240px;padding:20px;min-height:100vh;width:calc(100% - 240px)}

        :root{--bl:#3b82f6;--gr:#10b981;--am:#f59e0b;--rd:#ef4444;--pu:#8b5cf6;--tl:#06b6d4;--bdr:#e5e7eb;--txt:#111827;--muted:#6b7280;--r:12px;--sh:0 1px 3px rgba(0,0,0,.08),0 1px 2px rgba(0,0,0,.05)}
        .db-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--bdr)}
        .db-hdr h1{font-size:20px;font-weight:700;margin:0;display:flex;align-items:center;gap:10px}
        .db-hdr h1 i{color:var(--bl)}
        .db-date{font-size:13px;color:var(--muted);background:#fff;border:1px solid var(--bdr);border-radius:8px;padding:6px 14px}

        .db-kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:1.5rem}
        .db-kpi{background:#fff;border:1px solid var(--bdr);border-radius:var(--r);padding:1.1rem 1.2rem;box-shadow:var(--sh);display:flex;flex-direction:column;gap:7px;position:relative;overflow:hidden}
        .db-kpi::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--kc,var(--bl));border-radius:12px 12px 0 0}
        .db-kpi-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;background:var(--kb,#eff6ff);color:var(--kc,var(--bl))}
        .db-kpi-lbl{font-size:11.5px;color:var(--muted);font-weight:500}
        .db-kpi-val{font-size:22px;font-weight:700;line-height:1;color:var(--txt)}
        .db-kpi-sub{font-size:11px;color:var(--muted)}

        .db-main{display:grid;grid-template-columns:1fr 1.9fr;gap:14px;margin-bottom:14px}
        @media(max-width:860px){.db-main{grid-template-columns:1fr}.db-kpi-grid{grid-template-columns:1fr 1fr}}

        .db-card{background:#fff;border:1px solid var(--bdr);border-radius:var(--r);box-shadow:var(--sh);overflow:hidden;margin-bottom:14px}
        .db-card-hd{padding:.85rem 1.2rem;border-bottom:1px solid var(--bdr);display:flex;align-items:center;justify-content:space-between}
        .db-card-hd h2{font-size:14px;font-weight:600;margin:0;display:flex;align-items:center;gap:8px}
        .db-card-hd h2 i{color:var(--bl);font-size:15px}
        .db-card-bd{padding:1.1rem 1.2rem}
        .db-link{font-size:12px;color:var(--bl);text-decoration:none;font-weight:500}
        .db-link:hover{text-decoration:underline}

        .db-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px}
        .db-row-lbl{font-size:13px;color:var(--muted);display:flex;align-items:center;gap:6px}
        .db-dot{width:8px;height:8px;border-radius:50%;display:inline-block}
        .db-row-val{font-weight:700;font-size:15px}
        .db-prog{height:5px;border-radius:99px;background:#e5e7eb;margin-bottom:13px;overflow:hidden}
        .db-prog-bar{height:100%;border-radius:99px;transition:width .8s ease}

        .db-av{width:30px;height:30px;border-radius:50%;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex-shrink:0}

        .db-tbl{width:100%;border-collapse:collapse;font-size:13px}
        .db-tbl th{padding:9px 14px;text-align:left;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);border-bottom:1px solid var(--bdr);background:#f9fafb;text-transform:uppercase}
        .db-tbl td{padding:10px 14px;border-bottom:1px solid #f3f4f6;vertical-align:middle}
        .db-tbl tr:last-child td{border-bottom:none}
        .db-tbl tr:hover td{background:#f8fafc}
        .db-empty{text-align:center;padding:2.5rem 1rem;color:var(--muted);font-size:13px}
        .db-empty i{font-size:30px;display:block;margin-bottom:8px;opacity:.35}
    </style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/QLPHONGTRO/main/main.php'; ?>

<div >

    <div class="db-hdr">
        <h1><i class="fa fa-chart-pie"></i> Tổng quan hệ thống</h1>
    </div>

    <div class="db-kpi-grid">
        <div class="db-kpi" style="--kc:#3b82f6;--kb:#eff6ff">
            <div class="db-kpi-icon"><i class="fa fa-door-open"></i></div>
            <div class="db-kpi-lbl">Tổng số phòng</div>
            <div class="db-kpi-val"><?= $tong_phong ?></div>
            <div class="db-kpi-sub"><?= $phong_da_thue ?> đang thuê · <?= $phong_trong ?> trống</div>
        </div>
        <div class="db-kpi" style="--kc:#8b5cf6;--kb:#f5f3ff">
            <div class="db-kpi-icon"><i class="fa fa-users"></i></div>
            <div class="db-kpi-lbl">Khách đang thuê</div>
            <div class="db-kpi-val"><?= $tong_khach_thue ?></div>
            <div class="db-kpi-sub">Hợp đồng hiệu lực</div>
        </div>
        <div class="db-kpi" style="--kc:#10b981;--kb:#ecfdf5">
            <div class="db-kpi-icon"><i class="fa fa-dollar-sign"></i></div>
            <div class="db-kpi-lbl">Doanh thu tháng này</div>
            <div class="db-kpi-val" style="font-size:16px"><?= number_format($doanh_thu_thang,0,',','.') ?></div>
            <div class="db-kpi-sub">VNĐ đã thu được</div>
        </div>
        <div class="db-kpi" style="--kc:#f59e0b;--kb:#fffbeb">
    <div class="db-kpi-icon"><i class="fa fa-tools"></i></div>
    <div class="db-kpi-lbl">Chi phí sửa chữa</div>
    <div class="db-kpi-val" style="font-size:16px; color:#ef4444">
        <?= number_format($chi_phi_sua_chua_thang_nay, 0, ',', '.') ?> đ
    </div>
    <div class="db-kpi-sub">Tổng chi phí chủ nhà đã chi trong tháng <?= date('m/Y') ?></div>
</div>
        <div class="db-kpi" style="--kc:#ef4444;--kb:#fef2f2">
            <div class="db-kpi-icon"><i class="fa fa-exclamation-circle"></i></div>
            <div class="db-kpi-lbl">Hóa đơn chưa thu</div>
            <div class="db-kpi-val"><?= $hd_chua_tt ?></div>
            <div class="db-kpi-sub">Tháng <?= date('m/Y') ?></div>
        </div>
        <div class="db-kpi" style="--kc:#06b6d4;--kb:#ecfeff">
            <div class="db-kpi-icon"><i class="fa fa-file-contract"></i></div>
            <div class="db-kpi-lbl">Hợp đồng sắp hết hạn</div>
            <div class="db-kpi-val"><?= $hd_sap_het_han ?></div>
            <div class="db-kpi-sub">Trong 30 ngày tới</div>
        </div>
    </div>

    <div class="db-main">

        <div class="db-card">
            <div class="db-card-hd">
                <h2><i class="fa fa-building"></i> Thống kê phòng</h2>
                <a href="admin.php?controller=room" class="db-link">Xem tất cả →</a>
            </div>
            <div class="db-card-bd">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:1.25rem">
                    <div style="position:relative;width:110px;height:110px;flex-shrink:0">
                        <canvas id="donutChart" width="110" height="110"></canvas>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;line-height:1.2;pointer-events:none">
                            <div style="font-size:21px;font-weight:700"><?= $ty_le_lap_day ?>%</div>
                            <div style="font-size:10px;color:#6b7280">lấp đầy</div>
                        </div>
                    </div>
                    <div style="flex:1;display:flex;flex-direction:column;gap:8px">
                        <?php foreach ([['#3b82f6','Đang thuê',$phong_da_thue],['#10b981','Phòng trống',$phong_trong],['#f59e0b','Bảo trì',$phong_bao_tri]] as [$c,$lbl,$v]): ?>
                        <div style="display:flex;align-items:center;gap:7px;font-size:12.5px;color:#6b7280">
                            <span style="width:10px;height:10px;border-radius:2px;background:<?= $c ?>;flex-shrink:0"></span>
                            <?= $lbl ?>: <strong style="color:#111"><?= $v ?></strong>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <hr style="border:none;border-top:1px solid #f3f4f6;margin:0 0 1rem">
                <?php foreach ([['Phòng đang thuê',$phong_da_thue,'#3b82f6'],['Phòng trống',$phong_trong,'#10b981'],['Phòng bảo trì',$phong_bao_tri,'#f59e0b']] as [$lbl,$v,$c]):
                    $w = $tong_phong > 0 ? round($v/$tong_phong*100) : 0; ?>
                <div style="margin-bottom:.55rem">
                    <div class="db-row">
                        <span class="db-row-lbl"><span class="db-dot" style="background:<?= $c ?>"></span><?= $lbl ?></span>
                        <span class="db-row-val"><?= $v ?></span>
                    </div>
                    <div class="db-prog"><div class="db-prog-bar" style="width:<?= $w ?>%;background:<?= $c ?>"></div></div>
                </div>
                <?php endforeach; ?>
                <div style="display:flex;justify-content:space-between;font-size:12px;color:#6b7280;margin-top:.3rem">
                    <span>Tổng: <strong style="color:#111"><?= $tong_phong ?> phòng</strong></span>
                    <span>Tỷ lệ lấp đầy: <strong style="color:#3b82f6"><?= $ty_le_lap_day ?>%</strong></span>
                </div>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-hd">
                <h2><i class="fa fa-chart-bar"></i> Doanh thu 6 tháng gần nhất</h2>
                <a href="admin.php?controller=invoice" class="db-link">Chi tiết →</a>
            </div>
            <div class="db-card-bd">
                <div style="position:relative;width:100%;height:265px">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <div class="db-card">
        <div class="db-card-hd">
            <h2><i class="fa fa-file-contract"></i> Hợp đồng đang hiệu lực</h2>
            <a href="admin.php?controller=contract" class="db-link">Xem tất cả →</a>
        </div>
        <?php if (empty($hop_dong_hieu_luc)): ?>
            <div class="db-card-bd">
                <div class="db-empty"><i class="fa fa-folder-open"></i>Chưa có hợp đồng hiệu lực.</div>
            </div>
        <?php else:
            $av_colors = ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4'];
        ?>
            <table class="db-tbl">
                <thead>
                    <tr>
                        <th>Khách thuê</th>
                        <th>Phòng</th>
                        <th>Điện thoại</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th style="text-align:right">Giá thuê / tháng</th>
                        <th style="text-align:center">Thời hạn còn lại</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($hop_dong_hieu_luc as $hd):
                    $initials = mb_substr($hd['ho_ten'], 0, 1, 'UTF-8');
                    $bg       = $av_colors[$hd['id'] % count($av_colors)];
                    $con_lai  = '—'; $cl_style = 'color:#6b7280';
                    if (!empty($hd['ngay_ket_thuc'])) {
                        $diff    = (new DateTime())->diff(new DateTime($hd['ngay_ket_thuc']))->days;
                        $con_lai = $diff . ' ngày';
                        $cl_style = $diff <= 30 ? 'color:#ef4444;font-weight:700' : 'color:#10b981;font-weight:600';
                    }
                ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:9px">
                                <div class="db-av" style="background:<?= $bg ?>"><?= $initials ?></div>
                                <span style="font-weight:600"><?= htmlspecialchars($hd['ho_ten'],ENT_QUOTES,'UTF-8') ?></span>
                            </div>
                        </td>
                        <td>
                            <span style="background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:600;padding:3px 10px;border-radius:99px">
                                <?= htmlspecialchars($hd['ten_phong'],ENT_QUOTES,'UTF-8') ?>
                            </span>
                        </td>
                        <td style="color:#6b7280"><?= htmlspecialchars($hd['so_dien_thoai'] ?? '—',ENT_QUOTES,'UTF-8') ?></td>
                        <td style="color:#6b7280"><?= !empty($hd['ngay_bat_dau']) ? date('d/m/Y',strtotime($hd['ngay_bat_dau'])) : '—' ?></td>
                        <td style="color:#6b7280"><?= !empty($hd['ngay_ket_thuc']) ? date('d/m/Y',strtotime($hd['ngay_ket_thuc'])) : '—' ?></td>
                        <td style="text-align:right;font-weight:700;color:#3b82f6"><?= number_format($hd['gia_thue'],0,',','.') ?> đ</td>
                        <td style="text-align:center;<?= $cl_style ?>"><?= $con_lai ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function(){
    var labels = <?= $chart_labels_json ?>;
    var data   = <?= $chart_data_json ?>;
    var donutD = <?= $donut_data ?>;
    var donutL = <?= $donut_labels ?>;

    var ctxBar = document.getElementById('revenueChart');
    if(ctxBar){
        new Chart(ctxBar,{
            type:'bar',
            data:{
                labels:labels,
                datasets:[{
                    label:'Doanh thu',
                    data:data,
                    backgroundColor:'rgba(59,130,246,.75)',
                    borderColor:'#3b82f6',
                    borderWidth:1.5,
                    borderRadius:6,
                    borderSkipped:false
                }]
            },
            options:{
                responsive:true,
                maintainAspectRatio:false,
                plugins:{
                    legend:{display:false},
                    tooltip:{callbacks:{label:function(c){return ' '+c.parsed.y.toLocaleString('vi-VN')+' VNĐ';}}}
                },
                scales:{
                    x:{grid:{display:false},ticks:{font:{size:12},color:'#6b7280'}},
                    y:{
                        grid:{color:'rgba(0,0,0,.05)'},
                        ticks:{
                            font:{size:11},color:'#6b7280',
                            callback:function(v){
                                if(v>=1000000)return(v/1000000).toFixed(1)+'M';
                                if(v>=1000)return(v/1000)+'K';
                                return v;
                            }
                        }
                    }
                }
            }
        });
    }

    var ctxD = document.getElementById('donutChart');
    if(ctxD){
        new Chart(ctxD,{
            type:'doughnut',
            data:{
                labels:donutL,
                datasets:[{
                    data:donutD,
                    backgroundColor:['#3b82f6','#10b981','#f59e0b'],
                    borderWidth:2,
                    borderColor:'#fff'
                }]
            },
            options:{
                responsive:false,
                cutout:'68%',
                plugins:{
                    legend:{display:false},
                    tooltip:{callbacks:{label:function(c){return ' '+c.label+': '+c.parsed+' phòng';}}}
                }
            }
        });
    }
})();
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Kiểm tra xem có sự cố nào cần cảnh báo không
    const urgentDataCount = <?= isset($urgentReports) ? count($urgentReports) : 0 ?>;
    
    // 2. Kiểm tra trong Session Storage xem đã hiện chưa
    const hasShown = sessionStorage.getItem('urgentModalShown');

    // 3. Nếu có dữ liệu VÀ chưa từng hiện thì mới chạy
    if (urgentDataCount > 0 && !hasShown) {
        var myModal = new bootstrap.Modal(document.getElementById('urgentReportModal'));
        myModal.show();
        
        // 4. Lưu vào trình duyệt để lần sau F5 không bị hiện lại gây khó chịu
        sessionStorage.setItem('urgentModalShown', 'true');
    }
});
</script>
<div class="modal fade" id="urgentReportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-danger text-white border-0">
        <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>CẢNH BÁO: SỰ CỐ KHẨN CẤP & QUÁ HẠN</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="d-flex gap-3 mb-3">
            <div class="alert alert-danger flex-fill m-0 py-2">Khẩn cấp: <span class="fw-bold"><?= $khancap_count ?></span></div>
            <div class="alert alert-warning flex-fill m-0 py-2">Quá hạn: <span class="fw-bold"><?= $quahan_count ?></span></div>
        </div>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Phòng</th>
                    <th>Sự cố</th>
                    <th>Quá hạn sự cố</th>
                    <th>Liên hệ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($urgentReports as $r): ?>
                <tr>
                    <td class="fw-bold"><?= $r['ten_phong'] ?></td>
                    <td>
                        <?= $r['tieu_de'] ?> 
                        <?php 
                            $info = getMucDoInfo($r['muc_do_uu_tien']); 
                        ?>
                        <span class="badge <?= $info['class'] ?> text-white">
                            <?= $info['label'] ?>
                        </span>
                    </td>
                    
                    <td class="text-danger fw-bold"><?= $r['ngay_qua_han'] ?> ngày</td>
                    <td><small><?= $r['sdt_khach'] ?></small></td>
                    <td>
             <button type="button" class="btn btn-sm btn-link text-primary p-0" 
        onclick="openEditForm(<?= $r['id'] ?>, '<?= addslashes($r['trang_thai']) ?>', '<?= addslashes($r['muc_do_uu_tien']) ?>', <?= $r['chi_phi'] ?? 0 ?>, '<?= addslashes($r['ben_chiu_phi']) ?>', '<?= htmlspecialchars($r['mo_ta_phi'] ?? '') ?>')">
    <i class="fa fa-edit"></i>
</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
      </div>

      <div class="modal-footer border-0">
       
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Xem toàn bộ danh sách</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>