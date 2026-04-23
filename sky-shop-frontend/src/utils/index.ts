// skyshop 移动端 - 通用工具函数

import { getToken } from './request'

// 格式化价格，保留两位小数
export const formatPrice = (price: number | string): string => {
  const num = typeof price === 'string' ? parseFloat(price) : price
  return isNaN(num) ? '0.00' : num.toFixed(2)
}

// 时间戳转日期时间字符串
export const formatTime = (timestamp: number | string): string => {
  const date = new Date(typeof timestamp === 'string' ? parseInt(timestamp) * 1000 : timestamp * 1000)
  const y = date.getFullYear()
  const m = String(date.getMonth() + 1).padStart(2, '0')
  const d = String(date.getDate()).padStart(2, '0')
  const h = String(date.getHours()).padStart(2, '0')
  const min = String(date.getMinutes()).padStart(2, '0')
  return `${y}-${m}-${d} ${h}:${min}`
}

// 轻提示
export const toast = (title: string, icon: 'none' | 'success' | 'error' | 'loading' = 'none', duration = 1500) => {
  uni.showToast({ title, icon, duration })
}

// 加载提示
export const showLoading = (title = '加载中...') => {
  uni.showLoading({ title, mask: true })
}

export const hideLoading = () => {
  uni.hideLoading()
}

// 防抖函数
export const debounce = <T extends (...args: any[]) => any>(fn: T, delay = 300) => {
  let timer: ReturnType<typeof setTimeout> | null = null
  return function (this: any, ...args: Parameters<T>) {
    if (timer) clearTimeout(timer)
    timer = setTimeout(() => fn.apply(this, args), delay)
  }
}

// 检查是否已登录
export const checkLogin = (): boolean => {
  return !!getToken()
}

// 跳转到登录页
export const navigateToLogin = () => {
  uni.navigateTo({ url: '/pages/user/login' })
}

// 图片 URL 处理：相对路径拼接后端地址，绝对路径直接返回
export const imageUrl = (url: string): string => {
  if (!url) return ''
  if (url.startsWith('http')) return url
  return 'http://localhost:8888' + url
}
