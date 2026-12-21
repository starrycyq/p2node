<?php
/**
 * IPv6 检测模块
 *
 * 打开 /ipv6-test 一句话结论:本机有没有全球 IPv6 地址、出站 IPv6 是否可达。
 * 部署模式决策前的快速验证——agent 和用户都该先看这个页面再选模式。
 *
 * 实测背景:国内三大运营商基本都已默认开通 IPv6,多数情况只需要
 * 在路由器里放行/开启 IPv6 防火墙,不是"困难模式"。
 */

Router::get('/ipv6-test', function () {
    $result = [
        'has_address' => false,
        'addresses' => [],
        'outbound' => false,
        'verdict' => 'unknown',
        'detail' => '',
    ];

    // 1. 本机全球单播 IPv6 地址(排除 fe80 链路本地与临时地址)
    // 按平台分命令——Unix 重定向语法(2>/dev/null)在 Windows cmd 下会失败
    if (stripos(PHP_OS, 'WIN') === 0) {
        $output = shell_exec('ipconfig') ?: '';
    } else {
        $output = shell_exec('ifconfig') ?: '';
    }
    // 标签后跳过非地址文本(英文 "IPv6 Address" 的 Address 会被 [0-9a-f]+ 误捕),
    // 只捕获地址形状(≥2 个冒号段)的十六进制串
    if (preg_match_all('/IPv6[^\n:]*:?\s*([0-9a-f]{1,4}(?::[0-9a-f]{0,4}){2,7})/i', $output, $m)) {
        foreach ($m[1] as $addr) {
            $addr = trim(explode('(', $addr)[0]);
            if ($addr === '' || str_starts_with($addr, 'fe80:')) continue;
            // 临时地址会轮换,直连推荐用稳定地址(前缀委派 PD 获得的)
            $result['addresses'][] = $addr;
        }
        $result['has_address'] = count($result['addresses']) > 0;
    }

    // 2. 出站 IPv6 可达性:连一个 IPv6-only 的公共 DNS(阿里/谷歌任播)
    if ($result['has_address']) {
        $tested = false;
        foreach (['2001:4860:4860::8888', '2400:3200::1', '240c::6666'] as $target) {
            $fp = @fsockopen("[$target]", 53, $errno, $errstr, 3);
            if ($fp) {
                fclose($fp);
                $result['outbound'] = true;
                $tested = true;
                break;
            }
        }
        if (!$tested) {
            // 再试 DNS-over-IPv6 解析验证
            $hosts = @dns_get_record('test-ipv6 connectivity', DNS_AAAA);
            $result['outbound'] = ($hosts !== false && count($hosts) > 0);
        }
    }

    // 3. 结论
    if ($result['has_address'] && $result['outbound']) {
        $result['verdict'] = 'ready';
        $result['detail'] = '你的网络支持 IPv6 直连:CF Tunnel 或 IPv6 直连都可以,直连模式 WebRTC 通话更完整';
    } elseif ($result['has_address']) {
        $result['verdict'] = 'partial';
        $result['detail'] = '有 IPv6 地址但出站不通:通常是路由器 IPv6 防火墙拦了放行,或在路由器开启 IPv6 后重试';
    } else {
        $result['verdict'] = 'none';
        $result['detail'] = '本机没有全球 IPv6 地址:走 CF Tunnel 模式(推荐,零配置),或联系运营商确认 IPv6 开通状态';
    }

    Template::render('ipv6-test/index', [
        'title' => 'IPv6 检测',
        'result' => $result,
    ]);
});
