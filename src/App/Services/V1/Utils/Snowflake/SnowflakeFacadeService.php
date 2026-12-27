<?php
/*
 * @Descripttion: 雪花算法服务类 - 生成分布式唯一ID
 * @version: v1
 * @Author: youhujun youhu8888@163.com
 * @Date: 2026-01-14 16:36:58
 * @LastEditors: youhujun youhu8888@163.com
 * @LastEditTime: 2026-12-27 12:00:00
 * @FilePath: App\Services\V1\Utils\Snowflake\SnowflakeFacadeService.php
 * Copyright (C) 2026 youhujun. All rights reserved.
 */

namespace YouHuJun\Tool\App\Services\V1\Utils\Snowflake;

use Godruoyi\Snowflake\Snowflake;

class SnowflakeFacadeService
{
    /**
     * 生成雪花ID（返回int类型）
     *
     * @param int|null $machineId 机器ID，不传则默认为1
     * @param string|null $startTime 起始时间，格式：Y-m-d H:i:s，不传则使用当天零点
     * @return int
     */
    public function generate(?int $machineId = null, ?string $startTime = null): int
    {
        $snowflake = $this->createSnowflake($machineId, $startTime);
        return (int) $snowflake->id();
    }

    /**
     * 生成雪花ID（int类型，别名方法）
     *
     * @param int|null $machineId 机器ID，不传则默认为1
     * @param string|null $startTime 起始时间，格式：Y-m-d H:i:s，不传则使用当天零点
     * @return int
     */
    public function id(?int $machineId = null, ?string $startTime = null): int
    {
        return $this->generate($machineId, $startTime);
    }

    /**
     * 解析雪花ID（返回详细信息）
     *
     * @param string|int $id 雪花ID
     * @param int|null $machineId 机器ID，可选参数
     * @param string|null $startTime 起始时间，格式：Y-m-d H:i:s，可选参数
     * @return array
     */
    public function parse(string|int $id, ?int $machineId = null, ?string $startTime = null): array
    {
        $snowflake = $this->createSnowflake($machineId, $startTime);
        return $snowflake->parse((string) $id);
    }

    /**
     * 创建雪花算法实例
     *
     * @param int|null $machineId 机器ID，不传则默认为1
     * @param string|null $startTime 起始时间，格式：Y-m-d H:i:s，不传则使用当天零点
     * @return Snowflake
     */
    private function createSnowflake(?int $machineId = null, ?string $startTime = null): Snowflake
    {
        $machineId = $machineId ?? 1;
        $startTimeStamp = $startTime !== null
            ? strtotime($startTime) * 1000
            : strtotime(date('Y-m-d')) * 1000;

        // Snowflake 构造函数签名：__construct(int $datacenter = -1, int $workerId = -1)
        // 将 machineId 作为 workerId 传入（datacenter 固定 0），避免 workerId 随机
        $snowflake = new Snowflake(0, $machineId);
        $snowflake->setStartTimeStamp($startTimeStamp);

        // 使用默认的随机序列号解析器（RandomSequenceResolver）
        // 说明：分片算法为 uid % 总分片数，取雪花ID的低位（序列号）。
        // 低并发场景下自增序列号会"跨毫秒归零"导致所有数据落同一分片，
        // 随机序列号能让数据在任意时刻都相对均匀地散落到各分片。
        // 无需额外 setSequenceResolver，保持默认即可。

        return $snowflake;
    }
}
