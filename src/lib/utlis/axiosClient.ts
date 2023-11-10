import axios from "axios";

const BASE_URL =
  process.env.NODE_ENV === "production"
    ? "https://staging-sofresh.herokuapp.com/api/v1"
    : "https://api-sofresh.herokuapp.com/api/v1";
// ? process.env.SOFRESH_PROD
// : process.env.SOFRESH_DEV

export const axiosClient = axios.create({
  baseURL: BASE_URL,
});

//: ? 'https://staging-sofresh.herokuapp.com/api/v1'
// 'https://api-sofresh.herokuapp.com/api/v1'
// export const axiosClient = axios.create({
//   baseURL: process.env.REACT_APP_API_URI,
// })
