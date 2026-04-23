import { defineStore } from 'pinia'
import { ref } from 'vue'
import { removeToken } from '@/utils/request'

export const useUserStore = defineStore('user', () => {
  const token = ref('')
  const userInfo = ref<any>({})

  const setToken = (val: string) => {
    token.value = val
  }

  const setUserInfo = (info: any) => {
    userInfo.value = info
  }

  const logout = () => {
    token.value = ''
    userInfo.value = {}
    removeToken()
  }

  const isLoggedIn = () => {
    return !!token.value
  }

  return { token, userInfo, setToken, setUserInfo, logout, isLoggedIn }
}, {
  unistorage: true
})
