import { useQuery } from "@tanstack/react-query";
import { api } from "@/lib/axios";

export const usePencarian = (keyword: string) => {
  return useQuery({
    queryKey: ["extension", keyword],

    queryFn: async () => {
      const response = await api.get("/domain/config/search", {
        params: {
          q: keyword,
        },
      });

      const data = response.data?.data ?? response.data;

      return Array.isArray(data) ? data : [];
    },

    enabled: keyword.trim().length > 0,
  });
};

export const usePencarianAll = () => {
  return useQuery({
    queryKey: ["extension"],

    queryFn: async () => {
      const response = await api.get("/domain/config");

      const data = response.data?.data ?? response.data;
    //   console.log(data.extensions);
      return Array.isArray(data.extensions) ? data.extensions : [];
    },

    // enabled: keyword.trim().length > 0,
  });
};

export const useAvailable = (domain: string) => {
  return useQuery({
    queryKey: ["available", domain],

    queryFn: async () => {
      const response = await api.get("/domain/whois", {
        params: {
          domain: domain,
        },
      });

      const data = response.data?.data ?? response.data;

      return Array.isArray(data) ? data : [];
    },

    enabled: domain.trim().length > 0,
  });
};

export async function fetchAvailability(domain:string){
   const response = await api.get("/domain/whois", {
      params: {
        domain: `jagoanhosting.${domain}`,
      },
    });
    return response.data.data;
}