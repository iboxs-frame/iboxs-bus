<?php

namespace iboxs\bus;

class Bus
{
    public static $actions = []; 

    /**
     * 注册事件
     * @param string $action 事件名称
     * @param callable $regAction 事件回调函数
     * @return int 返回当前事件注册的索引
     */
    public static function regBus(string $action, callable $regAction) {
        if (isset(self::$actions[$action])) {
            $count = count(self::$actions[$action]);
            self::$actions[$action][]= $regAction;
            return $count;
        } else{
            self::$actions[$action]=[$regAction];
            return 0;
        }
    }

    /**
     * 注销事件
     * @param string $action 事件名称
     * @param int $index 事件注册的索引
     * @return bool 返回注销是否成功
     */
    public static function unRegBus(string $action,$index = 0) {
        if (isset(self::$actions[$action][$index])) {
            unset(self::$actions[$action][$index]);
            return true;
        } else{
            return false;
        }
    }

    /**
     * 注销事件
     * @param string $action 事件名称
     * @param callable $regAction 事件回调函数
     * @return bool 返回注销是否成功
     */
    public static function unRegBusAction(string $action,callable $regAction) {
        if (isset(self::$actions[$action])) {
            $index = array_search($regAction, self::$actions[$action]);
            if ($index !== false) {
                unset(self::$actions[$action][$index]);
                return true;
            }
        }
        return false;
    }

    /**
     * 获取事件
     * @param string $action 事件名称
     * @return array 返回事件回调函数数组
     */
    public static function getBus(string $action) {
        return self::$actions[$action] ?? [];
    }

    /**
     * 获取所有事件
     * @return array 返回所有事件回调函数数组
     */
    public static function getAllBus() {
        return self::$actions;
    }

    /**
     * 清除事件
     * @param string $action 事件名称
     * @return bool 返回清除是否成功
     */
    public static function clearBus(string $action) {
        if (isset(self::$actions[$action])) {
            unset(self::$actions[$action]);
            return true;
        } else{
            return false;
        }
    }

    /**
     * 清除所有事件
     * @return void
     */
    public static function clearAllBus() {
        self::$actions = [];
    }

    /**
     * 检查事件是否存在
     * @param string $action 事件名称
     * @return bool 返回事件是否存在
     */
    public static function hasBus(string $action) {
        return isset(self::$actions[$action]);
    }

    /**
     * 检查事件索引是否存在
     * @param string $action 事件名称
     * @param int $index 事件索引
     * @return bool 返回事件索引是否存在
     */
    public static function hasBusIndex(string $action, int $index) {
        return isset(self::$actions[$action][$index]);
    }

    /**
     * 触发事件
     * @param string $action 事件名称
     * @param mixed ...$params 事件回调函数的参数
     */
    public static function triggerBus(string $action, ...$params) {
        if (isset(self::$actions[$action])) {
            foreach (self::$actions[$action] as $regAction) {
                call_user_func_array($regAction, $params);
            }
        }
    }
}
