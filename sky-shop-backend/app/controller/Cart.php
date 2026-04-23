<?php

namespace app\controller;

use think\facade\Db;

class Cart extends BaseApi
{
    protected $middleware = [\app\middleware\JwtAuth::class];

    public function list()
    {
        $userId = $this->getUserId();
        $list = Db::name('cart')->alias('c')
            ->leftJoin('goods g', 'c.goods_id = g.id')
            ->leftJoin('goods_spec s', 'c.spec_id = s.id')
            ->where('c.user_id', $userId)
            ->field('c.id,c.goods_id,c.spec_id,c.quantity,g.name as goods_name,g.image as goods_image,g.price,s.name as spec_name,s.price as spec_price,s.stock as spec_stock,g.stock as goods_stock')
            ->order('c.create_time', 'desc')
            ->select()->toArray();

        foreach ($list as &$item) {
            $item['price'] = $item['spec_price'] > 0 ? $item['spec_price'] : $item['price'];
            $item['stock'] = $item['spec_stock'] > 0 ? $item['spec_stock'] : $item['goods_stock'];
            unset($item['spec_price'], $item['spec_stock'], $item['goods_stock']);
        }

        return $this->success($list);
    }

    public function add()
    {
        $userId = $this->getUserId();
        $goodsId = $this->request->post('goods_id', 0, 'intval');
        $specId = $this->request->post('spec_id', 0, 'intval');
        $quantity = $this->request->post('quantity', 1, 'intval');

        if (!$goodsId) return $this->error('参数错误');

        $goods = Db::name('goods')->find($goodsId);
        if (!$goods || $goods['status'] != 1) return $this->error('商品不存在或已下架');

        $existing = Db::name('cart')->where('user_id', $userId)->where('goods_id', $goodsId)->where('spec_id', $specId)->find();
        if ($existing) {
            Db::name('cart')->where('id', $existing['id'])->inc('quantity', $quantity)->update();
        } else {
            Db::name('cart')->insert([
                'user_id'  => $userId,
                'goods_id' => $goodsId,
                'spec_id'  => $specId,
                'quantity' => $quantity,
            ]);
        }

        return $this->success();
    }

    public function update()
    {
        $userId = $this->getUserId();
        $id = $this->request->put('id', 0, 'intval');
        $quantity = $this->request->put('quantity', 1, 'intval');

        if (!$id || $quantity < 1) return $this->error('参数错误');

        Db::name('cart')->where('id', $id)->where('user_id', $userId)->update(['quantity' => $quantity]);
        return $this->success();
    }

    public function remove()
    {
        $userId = $this->getUserId();
        $ids = $this->request->post('ids', []);

        if (empty($ids)) return $this->error('请选择要删除的商品');

        Db::name('cart')->where('user_id', $userId)->whereIn('id', $ids)->delete();
        return $this->success();
    }
}
