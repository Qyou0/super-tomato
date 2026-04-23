<template>
  <view class="address-edit-page">
    <view class="form-section">
      <view class="form-item flex-row">
        <text class="form-label">收货人</text>
        <input class="form-input" v-model="form.name" placeholder="请输入收货人姓名" />
      </view>
      <view class="form-item flex-row">
        <text class="form-label">手机号</text>
        <input class="form-input" v-model="form.phone" placeholder="请输入手机号" type="number" maxlength="11" />
      </view>
      <view class="form-item flex-row">
        <text class="form-label">所在地区</text>
        <view class="form-input region-input" @tap="showRegionPicker = true">
          <text :class="{ placeholder: !regionText }">{{ regionText || '请选择省/市/区' }}</text>
        </view>
      </view>
      <view class="form-item flex-row">
        <text class="form-label">详细地址</text>
        <textarea class="form-textarea" v-model="form.detail" placeholder="请输入详细地址" maxlength="200" />
      </view>
      <view class="form-item flex-row" @tap="form.is_default = !form.is_default">
        <text class="form-label">设为默认地址</text>
        <view class="switch-box" :class="{ active: form.is_default }">
          <text class="switch-dot"></text>
        </view>
      </view>
    </view>

    <view class="submit-wrap safe-bottom">
      <button class="btn-primary" @tap="saveAddress">保存</button>
    </view>

    <view class="region-mask" v-if="showRegionPicker" @tap="showRegionPicker = false"></view>
    <view class="region-picker" :class="{ show: showRegionPicker }">
      <picker-view class="region-picker-view" :value="regionIndex" @change="onRegionChange">
        <picker-view-column>
          <view v-for="item in provinceList" :key="item.code" class="picker-item">{{ item.name }}</view>
        </picker-view-column>
        <picker-view-column>
          <view v-for="item in cityList" :key="item.code" class="picker-item">{{ item.name }}</view>
        </picker-view-column>
        <picker-view-column>
          <view v-for="item in districtList" :key="item.code" class="picker-item">{{ item.name }}</view>
        </picker-view-column>
      </picker-view>
      <button class="btn-primary" @tap="confirmRegion" style="margin: 20rpx;">确定</button>
    </view>
  </view>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { onLoad } from '@dcloudio/uni-app'
import { addressApi } from '@/api'

const form = ref({
  id: 0,
  name: '',
  phone: '',
  province: '',
  city: '',
  district: '',
  detail: '',
  is_default: false
})

const showRegionPicker = ref(false)
const provinceList = ref<any[]>([])
const cityList = ref<any[]>([])
const districtList = ref<any[]>([])
const regionIndex = ref([0, 0, 0])

const regionText = computed(() => {
  if (form.value.province) return `${form.value.province} ${form.value.city} ${form.value.district}`
  return ''
})

onLoad((options: any) => {
  if (options?.id) loadDetail(parseInt(options.id))
  initRegion()
})

const loadDetail = async (id: number) => {
  try {
    const res = await addressApi.getDetail(id)
    form.value = { ...form.value, ...res.data }
  } catch (e) { }
}

const initRegion = () => {
  provinceList.value = [
    { code: '110000', name: '北京市' },
    { code: '310000', name: '上海市' },
    { code: '440000', name: '广东省' },
    { code: '330000', name: '浙江省' },
    { code: '320000', name: '江苏省' },
    { code: '510000', name: '四川省' },
    { code: '420000', name: '湖北省' },
    { code: '430000', name: '湖南省' },
    { code: '370000', name: '山东省' },
    { code: '410000', name: '河南省' },
    { code: '130000', name: '河北省' },
    { code: '340000', name: '安徽省' },
    { code: '350000', name: '福建省' },
    { code: '360000', name: '江西省' },
    { code: '610000', name: '陕西省' },
  ]
  if (provinceList.value.length > 0) {
    cityList.value = [{ code: '110100', name: '北京市' }]
    districtList.value = [{ code: '110101', name: '东城区' }, { code: '110102', name: '西城区' }]
  }
}

const onRegionChange = (e: any) => {
  regionIndex.value = e.detail.value
}

const confirmRegion = () => {
  const p = provinceList.value[regionIndex.value[0]]
  const c = cityList.value[regionIndex.value[1]]
  const d = districtList.value[regionIndex.value[2]]
  if (p) form.value.province = p.name
  if (c) form.value.city = c.name
  if (d) form.value.district = d.name
  showRegionPicker.value = false
}

const saveAddress = async () => {
  if (!form.value.name) { uni.showToast({ title: '请输入收货人', icon: 'none' }); return }
  if (!form.value.phone) { uni.showToast({ title: '请输入手机号', icon: 'none' }); return }
  if (!form.value.province) { uni.showToast({ title: '请选择地区', icon: 'none' }); return }
  if (!form.value.detail) { uni.showToast({ title: '请输入详细地址', icon: 'none' }); return }
  try {
    await addressApi.save(form.value)
    uni.showToast({ title: '保存成功', icon: 'success' })
    setTimeout(() => uni.navigateBack(), 1500)
  } catch (e) { }
}
</script>

<style lang="scss" scoped>
.address-edit-page {
  min-height: 100vh;
  background: #f5f5f5;
  padding-bottom: 120rpx;
}

.form-section {
  background: #fff;
  margin: 16rpx 24rpx;
  border-radius: 16rpx;
  overflow: hidden;
}

.form-item {
  padding: 24rpx;
  border-bottom: 1rpx solid #f5f5f5;
  align-items: flex-start;

  &:last-child { border-bottom: none; }
}

.form-label {
  width: 160rpx;
  font-size: 28rpx;
  color: #333;
  flex-shrink: 0;
  line-height: 48rpx;
}

.form-input {
  flex: 1;
  font-size: 28rpx;
  height: 48rpx;
}

.region-input {
  height: 48rpx;
  display: flex;
  align-items: center;

  .placeholder { color: #999; }
}

.form-textarea {
  flex: 1;
  font-size: 28rpx;
  height: 120rpx;
  background: #f8f8f8;
  border-radius: 12rpx;
  padding: 16rpx;
}

.switch-box {
  width: 80rpx;
  height: 44rpx;
  border-radius: 22rpx;
  background: #ddd;
  position: relative;
  transition: background 0.3s;

  &.active { background: #ff4444; }
}

.switch-dot {
  width: 36rpx;
  height: 36rpx;
  border-radius: 50%;
  background: #fff;
  position: absolute;
  top: 4rpx;
  left: 4rpx;
  transition: left 0.3s;

  .active & { left: 40rpx; }
}

.submit-wrap {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 16rpx 24rpx;
  background: #fff;
}

.region-mask {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 99;
}

.region-picker {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: #fff;
  border-radius: 24rpx 24rpx 0 0;
  z-index: 100;
  transform: translateY(100%);
  transition: transform 0.3s;

  &.show { transform: translateY(0); }
}

.region-picker-view {
  height: 400rpx;
}

.picker-item {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28rpx;
}
</style>
