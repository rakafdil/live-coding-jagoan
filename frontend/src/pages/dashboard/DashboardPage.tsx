import { Navbar } from "@/components/Navbar";
import {
  usePencarian,
  usePencarianAll
} from "@/features/dashboard/hooks/useDashboardData";
import { api } from "@/lib/axios";
import { useDebounce } from "@/lib/useDebounce";
import { useState } from "react";


export function DashboardPage() {
  const [value, setValue] = useState("");
  const debouncedKeyword = useDebounce(value, 500);

  const { data = [], isFetching } = usePencarian(debouncedKeyword ?? "");
  
  const { data: extensions } = usePencarianAll();

  return (
    <div className="">
      <Navbar />
      <div className="flex flex-col mx-40">
        <form>
          <input
            type="text"
            className="w-full"
            placeholder="Search data..."
            value={value}
            onChange={(e) => {
              setValue(e.target.value);
            }}
          />
        </form>
        <div className="flex flex-col">
          {data.length > 0 ?
          data.map((d, i) =>
            <div key={i} className="text-black">
              jagoanhostings.{d.extension}
            </div>)
          : extensions && extensions.map((d, i) =>
            <div key={i} className="text-black">
              <div>jagoanhostings.{d.extension}</div>
              {/* <div>{fetchAvailability(d.extension)}</div> */}
            </div>
          )}
          
        </div>
      </div>
    </div>
  );
}
