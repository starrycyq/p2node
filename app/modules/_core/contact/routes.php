<?php
// 联系模块路由
//
// 历史说明:本模块原含访客留言 API(POST /api/messages),
// 现已迁移到独立的 messages 模块(app/modules/messages/routes.php),
// 该处带限流、邮箱校验、蜜罐字段,实现更完整。
//
// 通话信令由 Node.js 信令服务处理(server/signal-server.js,端口 8090),
// 浏览器端接入见 app/modules/_core/realtime/static/signal.js,
// 通话记录写入 data/call_logs.json,后台查看 /admin/call-logs。
//
// 本文件保留作为 contact 核心模块的 routes.php 占位,
// 如需为联系入口添加自定义路由,请在下方添加。
