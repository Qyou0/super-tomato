<?php

namespace app\admin\controller;

use think\App;

/**
 * 文件上传控制器
 * 处理后台的图片上传请求
 * layui upload组件上传后会请求此控制器
 */
class Upload extends BaseAdmin
{
    // 允许的图片扩展名
    protected $imageExts = 'jpg,jpeg,png,gif,bmp,webp';

    // 最大文件大小（5MB = 5*1024*1024字节）
    protected $maxSize = 5242880;

    /**
     * 图片上传
     * 接收layui upload组件提交的文件
     * 验证文件类型和大小后保存到 public/storage/uploads/ 目录
     * 返回layui要求的JSON格式：{code:1, data:{src:'图片URL'}}
     */
    public function image()
    {
        // 获取上传的文件对象
        $file = $this->request->file('file');
        if (!$file) {
            return json(['code' => 0, 'msg' => '请选择文件']);
        }
        try {
            // 验证文件扩展名
            $ext = strtolower($file->getOriginalExtension());
            $allowExts = explode(',', $this->imageExts);
            if (!in_array($ext, $allowExts)) {
                return json(['code' => 0, 'msg' => '只允许上传 ' . $this->imageExts . ' 格式的图片']);
            }
            // 验证文件大小
            if ($file->getSize() > $this->maxSize) {
                return json(['code' => 0, 'msg' => '图片大小不能超过5MB']);
            }
            // 使用ThinkPHP文件系统保存文件
            // disk('public') 对应 public/storage/ 目录
            // putFile()会自动生成唯一文件名
            $saveName = \think\facade\Filesystem::disk('public')->putFile('uploads', $file);
            $url = '/storage/' . $saveName;
            return json(['code' => 1, 'msg' => '上传成功', 'data' => ['src' => $url]]);
        } catch (\Exception $e) {
            return json(['code' => 0, 'msg' => $e->getMessage()]);
        }
    }
}
