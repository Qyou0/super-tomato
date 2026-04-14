<?php

namespace app\common\model;

use think\Model;

/**
 * 网站配置模型
 * 对应数据表：ys_config
 * 配置项按group分组：basic(基本设置)、contact(联系方式)、about(关于我们)
 * 每个配置项有name(键)、value(值)、type(类型:text/textarea/image/number)
 */
class Config extends Model
{
    protected $name = 'config';

    protected $autoWriteTimestamp = true;

    /**
     * 根据name获取单个配置值
     * @param string $name 配置键名，如 site_name
     * @param mixed  $default 默认值
     * @return string
     */
    public static function getConfig(string $name, $default = '')
    {
        $config = self::where('name', $name)->find();
        return $config ? $config->value : $default;
    }

    /**
     * 获取指定分组的所有配置（键值对形式）
     * 如 getGroup('basic') 返回 ['site_name'=>'优购科技', 'site_logo'=>'', ...]
     */
    public static function getGroup(string $group = 'basic'): array
    {
        $list = self::where('group', $group)
            ->order('sort', 'asc')
            ->select();
        $configs = [];
        foreach ($list as $item) {
            $configs[$item->name] = $item->value;
        }
        return $configs;
    }

    /**
     * 获取所有配置并按group分组
     * 返回格式：['basic'=>[模型对象,...], 'contact'=>[模型对象,...], 'about'=>[模型对象,...]]
     * 用于后台配置页面的Tab分组显示
     */
    public static function getAllGrouped(): array
    {
        $list = self::order('sort', 'asc')->select();
        $groups = [];
        foreach ($list as $item) {
            $groups[$item->group][] = $item;
        }
        return $groups;
    }

    /**
     * 根据name更新单个配置值
     * @param string $name 配置键名
     * @param mixed  $value 新值
     */
    public static function setConfig(string $name, $value): bool
    {
        $config = self::where('name', $name)->find();
        if ($config) {
            $config->value = is_array($value) ? json_encode($value) : (string)$value;
            return $config->save();
        }
        return false;
    }
}
